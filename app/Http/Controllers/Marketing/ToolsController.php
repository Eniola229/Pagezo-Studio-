<?php

declare(strict_types=1);

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class ToolsController extends Controller
{
    public const CATEGORIES = ['photo' => 'Photo studio', 'video' => 'Video studio', 'clip' => 'Clip and caption', 'record' => 'Record and polish'];

    public function index(): View
    {
        $tools = Tool::query()->where('active', true)->orderBy('sort')->get()->groupBy('category');

        return view('marketing.tools.index', ['groups' => $tools, 'labels' => self::CATEGORIES]);
    }

    public function show(string $slug): View
    {
        $tool = Tool::query()->where('slug', $slug)->where('active', true)->firstOrFail();

        return view('marketing.tools.show', [
            'tool' => $tool,
            'body' => Str::markdown((string) $tool->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]),
            'related' => Tool::query()->where('active', true)->where('category', $tool->category)->where('id', '!=', $tool->getKey())->orderBy('sort')->limit(3)->get(),
            'label' => self::CATEGORIES[$tool->category] ?? ucfirst($tool->category),
        ]);
    }
}
