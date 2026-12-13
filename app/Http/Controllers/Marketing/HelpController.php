<?php

declare(strict_types=1);

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\HelpArticle;
use App\Models\HelpCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HelpController extends Controller
{
    public function index(): View
    {
        $categories = HelpCategory::query()->where('active', true)->orderBy('sort')
            ->with(['articles' => fn ($q) => $q->where('active', true)])->get();

        return view('marketing.help.index', [
            'categories' => $categories,
            'popular' => HelpArticle::query()->where('active', true)->with('category')->orderByDesc('helpful_yes')->orderBy('sort')->limit(6)->get(),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['results' => []]);
        }
        $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], mb_substr($q, 0, 80)).'%';

        $results = HelpArticle::query()->where('active', true)->with('category')
            ->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('summary', 'like', $like)->orWhere('body', 'like', $like))
            ->orderByRaw('case when title like ? then 0 else 1 end', [$like])->limit(8)->get()
            ->filter(fn ($a) => $a->category && $a->category->active)
            ->map(fn ($a) => ['title' => $a->title, 'url' => route('help.article', [$a->category->slug, $a->slug]), 'category' => $a->category->name])
            ->values();

        return response()->json(['results' => $results]);
    }

    public function category(string $category): View
    {
        $cat = HelpCategory::query()->where('slug', $category)->where('active', true)->firstOrFail();

        return view('marketing.help.category', [
            'category' => $cat,
            'articles' => $cat->articles()->where('active', true)->get(),
        ]);
    }

    public function article(string $category, string $article): View
    {
        $cat = HelpCategory::query()->where('slug', $category)->where('active', true)->firstOrFail();
        $item = HelpArticle::query()->where('slug', $article)->where('help_category_id', $cat->getKey())->where('active', true)->firstOrFail();

        return view('marketing.help.article', [
            'category' => $cat,
            'article' => $item,
            'html' => Str::markdown($item->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]),
            'related' => HelpArticle::query()->where('help_category_id', $cat->getKey())->where('active', true)->where('id', '!=', $item->getKey())->orderBy('sort')->limit(4)->get(),
        ]);
    }
}
