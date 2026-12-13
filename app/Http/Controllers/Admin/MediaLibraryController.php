<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use App\Models\SiteMedia;
use App\Services\AuditLogger;
use App\Services\MediaService;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin > Media library: every stored file, with a safety check before anything in use is deleted. */
class MediaLibraryController extends Controller
{
    private const BRANDING_KEYS = ['branding.logo_light', 'branding.logo_dark', 'branding.favicon', 'branding.og'];

    public function index(Request $request, SettingsService $settings): View
    {
        $kind = (string) $request->query('kind', '');
        $owner = (string) $request->query('owner', '');
        $purpose = (string) $request->query('purpose', '');
        $q = trim((string) $request->query('q', ''));

        $files = MediaFile::query()->where('status', 'ready')->latest()
            ->when(in_array($kind, ['image', 'video', 'audio', 'document'], true), fn ($w) => $w->where('kind', $kind))
            ->when(in_array($owner, ['admin', 'user', 'system'], true), fn ($w) => $w->where('owner_type', $owner))
            ->when($purpose !== '', fn ($w) => $w->where('purpose', $purpose))
            ->when($q !== '', fn ($w) => $w->where('original_name', 'like', '%'.str_replace(['%', '_'], ['\\%', '\\_'], $q).'%'))
            ->paginate(36)->withQueryString();

        $ids = $files->pluck('id')->all();
        $inUse = SiteMedia::query()->whereIn('media_file_id', $ids)->orWhereIn('poster_media_file_id', $ids)->get()
            ->flatMap(fn ($s) => [$s->media_file_id => $s->label, $s->poster_media_file_id => $s->label.' (poster)'])->filter()->all();
        foreach (self::BRANDING_KEYS as $key) {
            if (($id = $settings->get($key)) && in_array($id, $ids, true)) {
                $inUse[$id] = ucfirst(str_replace(['branding.', '_'], ['Branding: ', ' '], $key));
            }
        }

        return view('admin.media.index', [
            'files' => $files,
            'inUse' => $inUse,
            'purposes' => MediaFile::query()->distinct()->pluck('purpose')->sort()->values(),
            'filters' => compact('kind', 'owner', 'purpose', 'q'),
            'usedBytes' => (int) MediaFile::query()->where('status', 'ready')->sum('size'),
        ]);
    }

    public function destroy(MediaFile $file, MediaService $media, SettingsService $settings, AuditLogger $audit): RedirectResponse
    {
        $slot = SiteMedia::query()->where('media_file_id', $file->getKey())->orWhere('poster_media_file_id', $file->getKey())->first();
        $branding = collect(self::BRANDING_KEYS)->first(fn ($k) => $settings->get($k) === $file->getKey());

        if ($slot || $branding) {
            return back()->with('error', 'This file is in use ('.($slot?->label ?? $branding).'). Replace or remove it there first.');
        }

        $name = $file->original_name;
        $media->delete($file);
        $audit->log('media.deleted', $file, ['name' => $name], []);

        return back()->with('status', $name.' deleted.');
    }
}
