<?php

declare(strict_types=1);

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TemplatesController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Template::query()->where('active', true)->orderBy('sort')->pluck('category')->unique()->values();
        $active = $request->query('category');
        if (! is_string($active) || ! $categories->contains($active)) {
            $active = null;
        }

        $templates = Template::query()->where('active', true)
            ->when($active, fn ($q) => $q->where('category', $active))
            ->orderBy('sort')->get();

        return view('marketing.templates', ['categories' => $categories, 'active' => $active, 'templates' => $templates]);
    }
}
