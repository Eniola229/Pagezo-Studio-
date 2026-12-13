<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use App\Models\FeatureOverride;
use App\Models\FeaturePause;
use App\Models\Plan;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\FeatureManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Feature Manager: plan matrix, global pause, scoped pauses and per-customer overrides. No deploy needed for any of it. */
class FeatureController extends Controller
{
    public function __construct(private readonly AuditLogger $audit, private readonly FeatureManager $features) {}

    public function index(): View
    {
        $plans = Plan::query()->orderBy('sort')->get();
        $features = Feature::query()->with('plans')->orderBy('group')->orderBy('sort')->get();
        $cells = [];
        foreach ($features as $f) {
            foreach ($f->plans as $p) {
                $cells[$f->getKey()][$p->getKey()] = ['enabled' => (bool) $p->pivot->enabled, 'limit' => $p->pivot->limit_value];
            }
        }

        return view('admin.features.index', [
            'plans' => $plans, 'groups' => $features->groupBy('group'), 'cells' => $cells,
            'pauses' => FeaturePause::query()->where('active', true)->with('feature')->latest()->get(),
            'overrides' => FeatureOverride::query()->with(['feature', 'user'])->latest()->limit(100)->get(),
            'allFeatures' => $features,
        ]);
    }

    public function saveMatrix(Request $request): RedirectResponse
    {
        $on = (array) $request->input('on', []);
        $limit = (array) $request->input('limit', []);
        DB::transaction(function () use ($on, $limit) {
            foreach (Feature::query()->get() as $f) {
                foreach (Plan::query()->get() as $p) {
                    $enabled = isset($on[$f->getKey()][$p->getKey()]);
                    $l = $limit[$f->getKey()][$p->getKey()] ?? null;
                    $row = DB::table('plan_features')->where('plan_id', $p->getKey())->where('feature_id', $f->getKey())->first();
                    $vals = ['enabled' => $enabled, 'limit_value' => ($l === null || $l === '') ? null : (int) $l, 'updated_at' => now()];
                    $row ? DB::table('plan_features')->where('id', $row->id)->update($vals) : DB::table('plan_features')->insert($vals + ['id' => (string) Str::orderedUuid(), 'plan_id' => $p->getKey(), 'feature_id' => $f->getKey(), 'created_at' => now()]);
                }
            }
        });
        $this->features->forget();
        $this->audit->log('features.matrix_saved');

        return back()->with('status', 'Plan matrix saved.');
    }

    public function status(Request $request, Feature $feature): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:active,paused,retired'], 'pause_message' => ['nullable', 'string', 'max:255'], 'resume_at' => ['nullable', 'date']]);
        $before = $feature->attributesToArray();
        $feature->update(['status' => $data['status'], 'pause_message' => $data['pause_message'] ?? null, 'resume_at' => $data['resume_at'] ?? null]);
        $this->features->forget();
        $this->audit->logChange('feature.status', $feature, $before);

        return back()->with('status', $feature->name.' is now '.$data['status'].'.');
    }

    public function addPause(Request $request): RedirectResponse
    {
        $data = $request->validate(['feature_id' => ['required', 'exists:features,id'], 'scope' => ['required', 'in:all,plan,country,user'], 'scope_value' => ['nullable', 'string', 'max:80'], 'message' => ['nullable', 'string', 'max:255'], 'resume_at' => ['nullable', 'date']]);
        if ($data['scope'] !== 'all' && blank($data['scope_value'] ?? null)) {
            return back()->withErrors(['scope_value' => 'Say which plan slug, country code or customer ID this pause is for.'])->withInput();
        }
        if ($data['scope'] === 'user' && ($u = User::query()->where('email', $data['scope_value'])->first())) {
            $data['scope_value'] = $u->getKey(); // an email is accepted and converted to the customer ID
        }
        $pause = FeaturePause::query()->create($data + ['active' => true]);
        $this->features->forget();
        $this->audit->log('feature.pause_added', $pause, [], $data);

        return back()->with('status', 'Pause added.');
    }

    public function removePause(FeaturePause $pause): RedirectResponse
    {
        $pause->update(['active' => false]);
        $this->features->forget();
        $this->audit->log('feature.pause_removed', $pause);

        return back()->with('status', 'Pause lifted.');
    }

    public function addOverride(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email'], 'feature_id' => ['required', 'exists:features,id'], 'enabled' => ['required', 'boolean'], 'limit_value' => ['nullable', 'integer', 'min:0'], 'expires_at' => ['nullable', 'date', 'after:now'], 'reason' => ['nullable', 'string', 'max:255']]);
        $user = User::query()->where('email', strtolower($data['email']))->first();
        if (! $user) {
            return back()->withErrors(['email' => 'No customer has that email.'])->withInput();
        }
        $o = FeatureOverride::query()->updateOrCreate(['user_id' => $user->getKey(), 'feature_id' => $data['feature_id']], ['enabled' => (bool) $data['enabled'], 'limit_value' => $data['limit_value'] ?? null, 'expires_at' => $data['expires_at'] ?? null, 'reason' => $data['reason'] ?? null, 'created_by' => auth('admin')->id()]);
        $this->features->forget();
        $this->audit->log('feature.override_set', $o, [], $data);

        return back()->with('status', 'Override saved. A pause still beats an override.');
    }

    public function removeOverride(FeatureOverride $override): RedirectResponse
    {
        $this->audit->log('feature.override_removed', $override);
        $override->delete();
        $this->features->forget();

        return back()->with('status', 'Override removed.');
    }
}
