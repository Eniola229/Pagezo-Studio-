<?php

declare(strict_types=1);

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Plan;
use App\Models\Template;
use App\Models\Testimonial;
use App\Models\Tool;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('marketing.home', [
            'tools' => Tool::query()->where('active', true)->orderBy('sort')->get(),
            'templates' => Template::query()->where('active', true)->orderBy('sort')->limit(8)->get(),
            'plans' => Plan::query()->where('status', 'active')->orderBy('sort')->get(),
            'faqs' => Faq::query()->where('active', true)->whereIn('group', ['general', 'pricing'])->orderBy('sort')->limit(6)->get(),
            'testimonials' => Testimonial::query()->where('active', true)->orderBy('sort')->limit(6)->get(),
        ]);
    }
}
