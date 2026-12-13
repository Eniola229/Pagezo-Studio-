<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index(Request $request, MediaService $media)
    {
        $kind = in_array($request->query('kind'), ['image', 'video', 'audio'], true) ? $request->query('kind') : null;

        $files = $request->user()->mediaFiles()->where('status', 'ready')
            ->when($kind, fn ($q) => $q->where('kind', $kind))
            ->latest()->paginate(24)->withQueryString();

        return view('app.library', [
            'files' => $files,
            'kind' => $kind,
            'used' => $media->usedBytes($request->user()),
            'quota' => $media->quotaBytes(),
            'maxMb' => (int) max(array_map('intval', (array) config('pagezo.media.max_mb'))),
        ]);
    }

    public function destroy(Request $request, MediaFile $file, MediaService $media): RedirectResponse
    {
        abort_unless($request->user()->can('delete', $file), 403);
        $media->delete($file);

        return back()->with('success', __('File deleted.'));
    }
}
