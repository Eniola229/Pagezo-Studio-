<?php

declare(strict_types=1);

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\HelpArticle;
use App\Models\HelpCategory;
use App\Models\LegalDocument;
use App\Models\Tool;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];
        foreach (['/', '/pricing', '/tools', '/templates', '/help', '/about', '/contact'] as $p) {
            $urls[] = ['loc' => site_url($p), 'lastmod' => null];
        }
        foreach (Tool::query()->where('active', true)->get(['slug', 'updated_at']) as $t) {
            $urls[] = ['loc' => site_url('/tools/'.$t->slug), 'lastmod' => $t->updated_at];
        }
        foreach (HelpCategory::query()->where('active', true)->get(['slug', 'updated_at']) as $c) {
            $urls[] = ['loc' => site_url('/help/'.$c->slug), 'lastmod' => $c->updated_at];
        }
        foreach (HelpArticle::query()->where('active', true)->with('category:id,slug,active')->get(['slug', 'help_category_id', 'updated_at']) as $a) {
            if ($a->category && $a->category->active) {
                $urls[] = ['loc' => site_url('/help/'.$a->category->slug.'/'.$a->slug), 'lastmod' => $a->updated_at];
            }
        }
        foreach (LegalDocument::query()->where('is_current', true)->get(['slug', 'updated_at']) as $d) {
            $urls[] = ['loc' => site_url('/legal/'.$d->slug), 'lastmod' => $d->updated_at];
        }

        return response()->view('marketing.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
