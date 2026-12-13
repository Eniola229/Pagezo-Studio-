<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin > Page SEO: title and description for each public page. The share image comes from Branding. */
class SeoController extends Controller
{
    public const PAGES = [
        'home' => 'Home', 'pricing' => 'Pricing', 'tools' => 'Tools', 'templates' => 'Templates',
        'help' => 'Help centre', 'about' => 'About', 'contact' => 'Contact',
    ];

    public function index(SettingsService $settings): View
    {
        $values = [];
        foreach (self::PAGES as $page => $label) {
            $values[$page] = ['title' => $settings->get("seo.$page.title", ''), 'description' => $settings->get("seo.$page.description", '')];
        }

        return view('admin.seo.index', ['pages' => self::PAGES, 'values' => $values]);
    }

    public function update(Request $request, SettingsService $settings, AuditLogger $audit): RedirectResponse
    {
        $rules = [];
        foreach (array_keys(self::PAGES) as $page) {
            $rules["seo.$page.title"] = ['nullable', 'string', 'max:70'];
            $rules["seo.$page.description"] = ['nullable', 'string', 'max:170'];
        }
        $data = $request->validate($rules);

        foreach (array_keys(self::PAGES) as $page) {
            foreach (['title', 'description'] as $field) {
                $v = trim((string) data_get($data, "seo.$page.$field", ''));
                $v === '' ? $settings->forget("seo.$page.$field") : $settings->set("seo.$page.$field", $v);
            }
        }
        $audit->log('seo.updated', null, [], ['pages' => array_keys(self::PAGES)]);

        return back()->with('status', 'Page SEO saved.');
    }
}
