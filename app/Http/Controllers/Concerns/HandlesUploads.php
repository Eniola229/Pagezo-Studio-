<?php

declare(strict_types=1);

namespace App\Http\Controllers\Concerns;

use App\Models\MediaFile;
use App\Services\MediaService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * JSON endpoints behind public/assets/js/uploader.js, shared by the user app and the admin panel.
 * The controller using it provides owner() and the route name prefix (for the local-disk fallback URL).
 *
 * Contract with uploader.js:
 *   init     -> {id, mode: single|multipart|direct, url?, headers?, part_size?}
 *   part     -> {url}                       (multipart only, one pre-signed URL per part)
 *   complete -> {media: {...}}              (parts: [{PartNumber, ETag}])
 *   direct   -> {media: {...}}              (multipart/form-data fallback when the disk cannot take direct uploads)
 */
trait HandlesUploads
{
    abstract protected function owner(): Model;

    abstract protected function uploadRoutePrefix(): string;

    /** Purposes this endpoint accepts. */
    protected function allowedPurposes(): array
    {
        return ['library'];
    }

    public function init(Request $request, MediaService $media): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'size' => ['required', 'integer', 'min:1'],
            'type' => ['required', 'string', 'max:120'],
            'purpose' => ['nullable', 'string', 'in:'.implode(',', $this->allowedPurposes())],
        ]);

        $result = $media->begin($this->owner(), [
            'filename' => $data['name'],
            'mime' => $data['type'],
            'size' => $data['size'],
            'purpose' => $data['purpose'] ?? 'library',
        ]);

        /** @var MediaFile $file */
        $file = $result['file'];

        return match ($result['mode']) {
            'server' => response()->json(['id' => $file->getKey(), 'mode' => 'direct', 'url' => route($this->uploadRoutePrefix().'.direct', [], false)]),
            'multipart' => response()->json(['id' => $file->getKey(), 'mode' => 'multipart', 'part_size' => $result['upload']['part_size']]),
            default => response()->json(['id' => $file->getKey(), 'mode' => 'single', 'url' => $result['upload']['url'], 'headers' => (object) $result['upload']['headers']]),
        };
    }

    public function part(Request $request, MediaService $media): JsonResponse
    {
        $data = $request->validate(['id' => ['required', 'uuid'], 'part' => ['required', 'integer', 'min:1', 'max:10000']]);
        $file = $this->ownedFile($data['id']);
        abort_unless($file->upload_id, 422, 'This upload is not a multipart upload.');

        return response()->json(['url' => $media->presignParts($file, 1, (int) $data['part'])[0]['url']]);
    }

    public function complete(Request $request, MediaService $media): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required', 'uuid'],
            'parts' => ['nullable', 'array', 'max:10000'],
            'parts.*.PartNumber' => ['required_with:parts', 'integer', 'min:1'],
            'parts.*.ETag' => ['required_with:parts', 'string', 'max:200'],
            'width' => ['nullable', 'integer'], 'height' => ['nullable', 'integer'], 'duration_ms' => ['nullable', 'integer'],
        ]);
        $file = $this->ownedFile($data['id']);

        $parts = collect($data['parts'] ?? [])->map(fn ($p) => ['number' => (int) $p['PartNumber'], 'etag' => (string) $p['ETag']])->all();
        $file = $media->complete($file, $parts, array_intersect_key($data, array_flip(['width', 'height', 'duration_ms'])));

        return response()->json(['media' => $this->present($file)]);
    }

    public function direct(Request $request, MediaService $media): JsonResponse
    {
        $request->validate(['id' => ['required', 'uuid'], 'file' => ['required', 'file']]);
        $file = $this->ownedFile($request->input('id'));
        /** @var UploadedFile $upload */
        $upload = $request->file('file');

        return response()->json(['media' => $this->present($media->storeServerUpload($file, $upload))]);
    }

    public function abort(Request $request, MediaService $media): JsonResponse
    {
        $data = $request->validate(['id' => ['required', 'uuid']]);
        $media->abort($this->ownedFile($data['id']));

        return response()->json(['ok' => true]);
    }

    protected function ownedFile(string $id): MediaFile
    {
        $file = MediaFile::query()->whereKey($id)->whereIn('status', ['pending', 'uploading'])->firstOrFail();
        abort_unless(request()->user()?->can('upload', $file), 403);

        return $file;
    }

    /** @return array<string, mixed> */
    protected function present(MediaFile $file): array
    {
        return ['id' => $file->getKey(), 'name' => $file->original_name, 'kind' => $file->kind, 'mime' => $file->mime, 'size' => $file->size, 'url' => $file->url(), 'status' => $file->status];
    }
}
