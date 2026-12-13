<?php

declare(strict_types=1);

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Services\LegalService;
use App\Services\BrandingService;
use App\Models\LegalDocument;
use Illuminate\Contracts\View\View;

class LegalController extends Controller
{
    public function show(string $slug, LegalService $legal, BrandingService $branding): View
    {
        $doc = $legal->current($slug);
        abort_if($doc === null, 404);

        // Fetch all current legal documents for the navigation links
        $navLegal = LegalDocument::query()
            ->where('is_current', true)
            ->orderBy('title')
            ->get(['slug', 'title']);

        return view('marketing.legal', [
            'doc' => $doc,
            'html' => $legal->render($doc),
            'navLegal' => $navLegal,
            'brand' => $branding->all(),
        ]);
    }
}