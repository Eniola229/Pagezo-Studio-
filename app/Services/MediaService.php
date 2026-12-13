<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\DeleteMediaObject;
use App\Models\Admin;
use App\Models\MediaFile;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Upload orchestration. In production the browser uploads straight to Cloudflare R2 using pre-signed URLs
 * (a single PUT, or multipart for big videos); the file never passes through PHP. In development the same
 * API falls back to a normal server upload to the local disk.
 */
class MediaService
{
    public function __construct(private readonly SettingsService $settings) {}

    public function diskFor(string $visibility): string
    {
        if (config('pagezo.media.disk') === 'r2') {
            return $visibility === 'public' ? 'r2_public' : 'r2';
        }

        return $visibility === 'public' ? 'public' : 'local';
    }

    public function supportsDirect(string $disk): bool
    {
        return in_array($disk, ['r2', 'r2_public'], true);
    }

    /** @return array<string, array<string, list<string>>> */
    private function allowed(bool $branding): array
    {
        $allowed = config('pagezo.media.allowed');
        if ($branding) {
            $allowed['image'] = array_merge($allowed['image'], config('pagezo.media.branding_extra'));
        }

        return $allowed;
    }

    public function kindFor(string $mime, bool $branding = false): ?string
    {
        foreach ($this->allowed($branding) as $kind => $mimes) {
            if (isset($mimes[$mime])) {
                return $kind;
            }
        }

        return null;
    }

    public function quotaBytes(): int
    {
        return (int) $this->settings->get('limits.user_storage_mb', config('pagezo.media.default_user_quota_mb')) * 1024 * 1024;
    }

    public function usedBytes(Model $owner): int
    {
        return (int) MediaFile::query()
            ->where('owner_type', $owner instanceof Admin ? 'admin' : 'user')
            ->where('owner_id', $owner->getKey())
            ->whereIn('status', ['pending', 'uploading', 'ready'])
            ->sum('size');
    }

    /**
     * Validate and register an upload. Returns the file row plus what the browser needs to upload it.
     *
     * @param  array{filename: string, mime: string, size: int, purpose?: string, visibility?: string, project_id?: ?string}  $data
     * @return array{file: MediaFile, mode: string, upload: array<string, mixed>}
     */
    public function begin(Model $owner, array $data): array
    {
        $isAdmin = $owner instanceof Admin;
        $purpose = $data['purpose'] ?? 'library';
        $branding = $isAdmin && $purpose === 'branding';
        $visibility = $isAdmin && ($data['visibility'] ?? 'private') === 'public' ? 'public' : 'private';
        if ($isAdmin && in_array($purpose, ['site', 'branding', 'template'], true)) {
            $visibility = 'public';
        }

        $mime = strtolower($data['mime']);
        $kind = $this->kindFor($mime, $branding);
        if ($kind === null) {
            throw ValidationException::withMessages(['file' => 'This file type is not supported.']);
        }

        $ext = strtolower(pathinfo($data['filename'], PATHINFO_EXTENSION));
        $validExt = $this->allowed($branding)[$kind][$mime] ?? [];
        if (! in_array($ext, $validExt, true)) {
            throw ValidationException::withMessages(['file' => 'The file extension does not match the file type.']);
        }

        $size = (int) $data['size'];
        $max = (int) (config("pagezo.media.max_mb.{$kind}") ?? 25) * 1024 * 1024;
        if ($size <= 0 || $size > $max) {
            throw ValidationException::withMessages(['file' => 'The file is too large. The limit for this type is '.round($max / 1048576).' MB.']);
        }

        if ($owner instanceof User && $this->usedBytes($owner) + $size > $this->quotaBytes()) {
            throw ValidationException::withMessages(['file' => 'You have run out of storage. Delete some files or upgrade your plan.']);
        }

        $prefix = config('pagezo.media.'.($visibility === 'public' ? 'public_prefix' : 'private_prefix'));
        $path = $prefix.'/'.preg_replace('/[^a-z0-9_-]/', '', strtolower($purpose)).'/'.Str::uuid().'.'.$ext;
        $disk = $this->diskFor($visibility);

        $file = MediaFile::query()->create([
            'owner_type' => $isAdmin ? 'admin' : 'user',
            'owner_id' => $owner->getKey(),
            'project_id' => $data['project_id'] ?? null,
            'kind' => $kind,
            'purpose' => $purpose,
            'disk' => $disk,
            'path' => $path,
            'visibility' => $visibility,
            'original_name' => mb_substr(basename(str_replace(['\\', "\0"], '/', $data['filename'])), 0, 255),
            'mime' => $mime,
            'size' => $size,
            'status' => 'pending',
        ]);

        if (! $this->supportsDirect($disk)) {
            return ['file' => $file, 'mode' => 'server', 'upload' => []];
        }

        $thresholdBytes = (int) config('pagezo.media.multipart_threshold_mb') * 1024 * 1024;
        $expires = now()->addMinutes((int) config('pagezo.media.presign_ttl_minutes'));

        if ($size > $thresholdBytes) {
            $partSize = (int) config('pagezo.media.part_size_mb') * 1024 * 1024;
            $client = Storage::disk($disk)->getClient();
            $result = $client->createMultipartUpload(['Bucket' => config("filesystems.disks.{$disk}.bucket"), 'Key' => $path, 'ContentType' => $mime]);
            $file->update(['upload_id' => $result['UploadId'], 'status' => 'uploading', 'meta' => ['part_size' => $partSize]]);

            return ['file' => $file, 'mode' => 'multipart', 'upload' => ['part_size' => $partSize, 'parts' => $this->presignParts($file, (int) ceil($size / $partSize))]];
        }

        $signed = Storage::disk($disk)->temporaryUploadUrl($path, $expires, ['ContentType' => $mime]);
        $file->update(['status' => 'uploading']);

        return ['file' => $file, 'mode' => 'direct', 'upload' => ['url' => $signed['url'], 'headers' => $this->browserHeaders($signed['headers'] ?? [])]];
    }

    /** Headers a browser may send (Host and Content-Length are set by the browser itself). */
    private function browserHeaders(array $headers): array
    {
        $out = [];
        foreach ($headers as $name => $value) {
            if (in_array(strtolower((string) $name), ['host', 'content-length'], true)) {
                continue;
            }
            $out[$name] = is_array($value) ? implode(',', $value) : $value;
        }

        return $out;
    }

    /** @return list<array{number: int, url: string}> */
    public function presignParts(MediaFile $file, int $count, int $from = 1): array
    {
        $client = Storage::disk($file->disk)->getClient();
        $bucket = config("filesystems.disks.{$file->disk}.bucket");
        $parts = [];
        for ($n = $from; $n < $from + $count; $n++) {
            $cmd = $client->getCommand('UploadPart', ['Bucket' => $bucket, 'Key' => $file->path, 'UploadId' => $file->upload_id, 'PartNumber' => $n]);
            $parts[] = ['number' => $n, 'url' => (string) $client->createPresignedRequest($cmd, '+'.(int) config('pagezo.media.presign_ttl_minutes').' minutes')->getUri()];
        }

        return $parts;
    }

    /** @return list<array{number: int, etag: string, size: int}> parts R2 already holds, so an interrupted upload can resume. */
    public function uploadedParts(MediaFile $file): array
    {
        $client = Storage::disk($file->disk)->getClient();
        $result = $client->listParts(['Bucket' => config("filesystems.disks.{$file->disk}.bucket"), 'Key' => $file->path, 'UploadId' => $file->upload_id]);

        return collect($result['Parts'] ?? [])->map(fn ($p) => ['number' => (int) $p['PartNumber'], 'etag' => (string) $p['ETag'], 'size' => (int) $p['Size']])->all();
    }

    /**
     * Finish a direct or multipart upload: assemble parts, confirm the object exists, check its real type, mark ready.
     *
     * @param  list<array{number: int, etag: string}>  $parts
     * @param  array{width?: ?int, height?: ?int, duration_ms?: ?int}  $dims
     */
    public function complete(MediaFile $file, array $parts = [], array $dims = []): MediaFile
    {
        $disk = Storage::disk($file->disk);

        if ($file->upload_id) {
            $client = $disk->getClient();
            usort($parts, fn ($a, $b) => $a['number'] <=> $b['number']);
            $client->completeMultipartUpload([
                'Bucket' => config("filesystems.disks.{$file->disk}.bucket"),
                'Key' => $file->path,
                'UploadId' => $file->upload_id,
                'MultipartUpload' => ['Parts' => array_map(fn ($p) => ['PartNumber' => (int) $p['number'], 'ETag' => $p['etag']], $parts)],
            ]);
            $file->upload_id = null;
        }

        if (! $disk->exists($file->path)) {
            $this->fail($file);
            throw ValidationException::withMessages(['file' => 'The upload did not arrive. Please try again.']);
        }

        $this->assertRealType($file);

        $file->fill([
            'status' => 'ready',
            'size' => (int) $disk->size($file->path),
            'width' => isset($dims['width']) ? max(0, min(20000, (int) $dims['width'])) ?: null : null,
            'height' => isset($dims['height']) ? max(0, min(20000, (int) $dims['height'])) ?: null : null,
            'duration_ms' => isset($dims['duration_ms']) ? max(0, min(86_400_000, (int) $dims['duration_ms'])) ?: null : null,
        ])->save();

        return $file;
    }

    /** Server-side upload for development, or when the disk cannot take direct uploads. */
    public function storeServerUpload(MediaFile $file, UploadedFile $upload): MediaFile
    {
        if ($upload->getSize() > $file->size + 1024 || $upload->getSize() === 0) {
            $this->fail($file);
            throw ValidationException::withMessages(['file' => 'The uploaded file does not match what was announced.']);
        }

        Storage::disk($file->disk)->putFileAs(dirname($file->path), $upload, basename($file->path), $file->isPublic() ? 'public' : 'private');

        return $this->complete($file, [], $this->localDimensions($file));
    }

    private function localDimensions(MediaFile $file): array
    {
        if ($file->kind !== 'image' || $file->mime === 'image/svg+xml') {
            return [];
        }
        $path = Storage::disk($file->disk)->path($file->path);
        $info = @getimagesize($path);

        return $info ? ['width' => $info[0], 'height' => $info[1]] : [];
    }

    /** Never trust the browser's Content-Type: read the first bytes and check them against what was declared. */
    private function assertRealType(MediaFile $file): void
    {
        $stream = Storage::disk($file->disk)->readStream($file->path);
        $head = is_resource($stream) ? (string) stream_get_contents($stream, 16384) : '';
        if (is_resource($stream)) {
            fclose($stream);
        }

        $sniffed = $head !== '' ? (new \finfo(FILEINFO_MIME_TYPE))->buffer($head) : false;
        $branding = $file->purpose === 'branding';

        $acceptable = match ($file->kind) {
            'image' => array_merge(array_keys($this->allowed($branding)['image']), $branding ? ['text/plain', 'text/xml', 'image/svg+xml'] : []),
            'video' => ['video/mp4', 'video/quicktime', 'video/webm', 'video/x-m4v'],
            'audio' => ['audio/mpeg', 'audio/wav', 'audio/x-wav', 'audio/mp4', 'audio/x-m4a', 'audio/ogg', 'application/ogg', 'audio/webm', 'video/webm', 'video/mp4'],
            'document' => ['application/pdf'],
            default => [],
        };

        if ($sniffed === false || ! in_array($sniffed, $acceptable, true)) {
            $this->fail($file);
            throw ValidationException::withMessages(['file' => 'The file content does not match its type, so it was rejected.']);
        }
    }

    private function fail(MediaFile $file): void
    {
        $file->update(['status' => 'failed']);
        DeleteMediaObject::dispatch($file->getKey());
    }

    public function abort(MediaFile $file): void
    {
        $file->delete();
        DeleteMediaObject::dispatch($file->getKey());
    }

    public function delete(MediaFile $file): void
    {
        $this->abort($file);
    }
}
