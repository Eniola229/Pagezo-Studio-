<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use App\Models\SiteMedia;
use App\Services\AuditLogger;
use App\Services\SiteMediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

/** Admin > Site media: every image and video on the public site, by named slot. */
class SiteMediaController extends Controller
{
    public function __construct(private readonly SiteMediaService $slots, private readonly AuditLogger $audit) {}

    public function index(Request $request): View
    {
        if (SiteMedia::query()->count() === 0) {
            $this->slots->sync();
        }

        $q = trim((string) $request->query('q', ''));
        $group = (string) $request->query('group', '');
        $kind = (string) $request->query('kind', '');
        $emptyOnly = $request->boolean('empty');

        $query = SiteMedia::query()->with(['file', 'poster'])->orderBy('group')->orderBy('sort');
        if ($q !== '') {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $q).'%';
            $query->where(fn ($w) => $w->where('label', 'like', $like)->orWhere('key', 'like', $like)->orWhere('group', 'like', $like));
        }
        if ($group !== '') {
            $query->where('group', $group);
        }
        if (in_array($kind, ['image', 'video'], true)) {
            $query->where('kind', $kind);
        }
        if ($emptyOnly) {
            $query->whereNull('media_file_id')->where(fn ($w) => $w->whereNull('fallback_url')->orWhere('fallback_url', ''));
        }

        $all = SiteMedia::query()->get(['group', 'media_file_id', 'fallback_url']);

        return view('admin.site-media.index', [
            'grouped' => $query->get()->groupBy('group'),
            'groups' => $all->pluck('group')->unique()->sort()->values(),
            'total' => $all->count(),
            'filled' => $all->filter(fn ($s) => $s->media_file_id || $s->fallback_url)->count(),
            'filters' => compact('q', 'group', 'kind', 'emptyOnly'),
            'uploadEndpoint' => preg_replace('#/init$#', '', route('admin.uploads.init', [], false)),
        ]);
    }

    public function update(Request $request, SiteMedia $slot): RedirectResponse
    {
        $data = $request->validate([
            'media_file_id' => ['nullable', 'uuid'],
            'poster_media_file_id' => ['nullable', 'uuid'],
            'alt' => ['nullable', 'string', 'max:255'],
            'fallback_url' => ['nullable', 'url:https', 'max:500'],
        ]);

        $before = $slot->only(['media_file_id', 'poster_media_file_id', 'alt', 'fallback_url']);

        if (! empty($data['media_file_id']) && $data['media_file_id'] !== $slot->media_file_id) {
            $file = $this->readyFile($data['media_file_id'], 'media_file_id');
            $this->assertKind($slot, $file, 'media_file_id');
            $this->slots->assign($slot, $file, 'media_file_id');
        }

        if (! empty($data['poster_media_file_id']) && $data['poster_media_file_id'] !== $slot->poster_media_file_id) {
            $poster = $this->readyFile($data['poster_media_file_id'], 'poster_media_file_id');
            if ($slot->kind !== 'video' || $poster->kind !== 'image') {
                throw ValidationException::withMessages(['poster_media_file_id' => 'A poster must be an image and only applies to video slots.']);
            }
            $this->slots->assign($slot, $poster, 'poster_media_file_id');
        }

        $slot->refresh()->fill(['alt' => $data['alt'] ?? null, 'fallback_url' => $data['fallback_url'] ?? null])->save();
        $this->slots->flush();
        $this->audit->log('site_media.updated', $slot, $before, $slot->only(['media_file_id', 'poster_media_file_id', 'alt', 'fallback_url']));

        return back()->with('status', $slot->label.' updated.')->withFragment('slot-'.$slot->getKey());
    }

    public function clear(Request $request, SiteMedia $slot): RedirectResponse
    {
        $what = $request->input('what', 'file');
        $before = $slot->only(['media_file_id', 'poster_media_file_id', 'fallback_url']);

        if ($what === 'poster') {
            $this->slots->assign($slot, null, 'poster_media_file_id');
        } else {
            $this->slots->assign($slot, null, 'media_file_id');
            $this->slots->assign($slot->refresh(), null, 'poster_media_file_id');
            $slot->refresh()->update(['fallback_url' => null]);
        }
        $this->slots->flush();
        $this->audit->log('site_media.cleared', $slot, $before, []);

        return back()->with('status', $slot->label.' now shows the placeholder again.')->withFragment('slot-'.$slot->getKey());
    }

    private function readyFile(string $id, string $field): MediaFile
    {
        $file = MediaFile::query()->whereKey($id)->where('status', 'ready')->first();
        if (! $file) {
            throw ValidationException::withMessages([$field => 'That upload is not finished or no longer exists. Please upload it again.']);
        }

        return $file;
    }

    private function assertKind(SiteMedia $slot, MediaFile $file, string $field): void
    {
        // Image slots take images only. Video slots take a video, or a still image as a fallback.
        $ok = $slot->kind === 'video' ? in_array($file->kind, ['video', 'image'], true) : $file->kind === 'image';
        if (! $ok) {
            throw ValidationException::withMessages([$field => $slot->kind === 'image' ? 'This slot needs an image.' : 'This slot needs a video or an image.']);
        }
    }
}
