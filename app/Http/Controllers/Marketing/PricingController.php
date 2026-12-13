<?php

declare(strict_types=1);

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\CreditPack;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\Plan;
use Illuminate\Contracts\View\View;

class PricingController extends Controller
{
    public function index(): View
    {
        $plans = Plan::query()->where('status', 'active')->with('features')->orderBy('sort')->get();
        $features = Feature::query()->where('status', '!=', 'hidden')->orderBy('sort')->get()->groupBy('group');

        // matrix[featureId][planId] => 'yes' | 'no' | int limit
        $matrix = [];
        foreach ($plans as $plan) {
            foreach ($plan->features as $feature) {
                if ($feature->pivot->enabled) {
                    $matrix[$feature->getKey()][$plan->getKey()] = $feature->pivot->limit_value !== null ? (int) $feature->pivot->limit_value : true;
                }
            }
        }

        return view('marketing.pricing', [
            'plans' => $plans,
            'groups' => $features,
            'matrix' => $matrix,
            'packs' => CreditPack::query()->where('active', true)->orderBy('sort')->get(),
            'faqs' => Faq::query()->where('active', true)->whereIn('group', ['pricing', 'general'])->orderByRaw("case when `group` = 'pricing' then 0 else 1 end")->orderBy('sort')->limit(8)->get(),
        ]);
    }
}
