<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalDocument;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Legal text is versioned: publishing creates a new version and keeps the old ones for the record. */
class LegalController extends Controller
{
    public function index(): View
    {
        $docs = LegalDocument::query()->where('is_current', true)->orderBy('title')->get();
        $counts = LegalDocument::query()->selectRaw('slug, count(*) as n')->groupBy('slug')->pluck('n', 'slug');

        return view('admin.legal.index', compact('docs', 'counts'));
    }

    public function edit(string $slug): View
    {
        $current = LegalDocument::query()->where('slug', $slug)->where('is_current', true)->firstOrFail();
        $history = LegalDocument::query()->where('slug', $slug)->orderByDesc('version')->get(['id', 'version', 'title', 'published_at', 'changelog', 'is_current']);

        return view('admin.legal.edit', compact('current', 'history'));
    }

    public function publish(Request $request, string $slug, AuditLogger $audit): RedirectResponse
    {
        $current = LegalDocument::query()->where('slug', $slug)->where('is_current', true)->firstOrFail();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'min:50'],
            'changelog' => ['required', 'string', 'max:255'],
        ]);

        if (trim($data['body']) === trim($current->body) && $data['title'] === $current->title) {
            return back()->withInput()->with('error', 'Nothing changed, so no new version was created.');
        }

        $doc = DB::transaction(function () use ($slug, $data, $current, $request) {
            $next = (int) LegalDocument::query()->where('slug', $slug)->max('version') + 1;
            LegalDocument::query()->where('slug', $slug)->update(['is_current' => false]);

            return LegalDocument::query()->create([
                'slug' => $slug, 'title' => $data['title'], 'body' => $data['body'], 'version' => $next, 'is_current' => true,
                'published_at' => now(), 'changelog' => $data['changelog'], 'created_by' => $request->user()?->getKey(),
            ]);
        });

        Cache::forget('marketing.nav');
        $audit->log('legal.published', $doc, ['version' => $current->version], ['version' => $doc->version, 'changelog' => $data['changelog']]);

        return redirect(route('admin.legal.edit', ['slug' => $slug], false))->with('status', $doc->title.' version '.$doc->version.' is now live.');
    }
}
