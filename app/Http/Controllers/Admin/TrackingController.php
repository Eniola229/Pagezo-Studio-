<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\FlushTrackingEvents;
use App\Models\TrackingEvent;
use App\Services\AuditLogger;
use App\Services\SettingsService;
use App\Services\Tracking\TrackingManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function __construct(private readonly SettingsService $settings, private readonly TrackingManager $tracking, private readonly AuditLogger $audit) {}

    public function index(): View
    {
        $platforms = [];
        foreach (TrackingManager::PLATFORMS as $p) {
            $driver = FlushTrackingEvents::driver($p);
            $platforms[$p] = [
                'name' => config("tracking.platforms.$p.name"), 'configured' => $driver->configured(), 'enabled' => $this->tracking->platformOn($p),
                'region_mode' => (string) $this->settings->get("tracking.$p.region_mode", 'all'), 'regions' => (string) $this->settings->get("tracking.$p.regions", ''),
                'events' => collect(config('tracking.events'))->mapWithKeys(fn ($label, $e) => [$e => ['label' => $label, 'on' => $this->tracking->eventOn($p, $e)]])->all(),
                'counts' => TrackingEvent::query()->where('platform', $p)->selectRaw('status, count(*) n')->groupBy('status')->pluck('n', 'status')->all(),
            ];
        }

        return view('admin.tracking.index', ['platforms' => $platforms, 'recent' => TrackingEvent::query()->latest('created_at')->limit(40)->get()]);
    }

    public function update(Request $request): RedirectResponse
    {
        foreach (TrackingManager::PLATFORMS as $p) {
            $this->settings->set("tracking.$p.enabled", $request->boolean("platform.$p.enabled"));
            $this->settings->set("tracking.$p.region_mode", in_array($request->input("platform.$p.region_mode"), ['all', 'only', 'except'], true) ? $request->input("platform.$p.region_mode") : 'all');
            $this->settings->set("tracking.$p.regions", preg_replace('/[^A-Za-z,]/', '', (string) $request->input("platform.$p.regions", '')));
            foreach (array_keys(config('tracking.events')) as $e) {
                $this->settings->set("tracking.$p.event.$e", $request->boolean("platform.$p.events.$e"));
            }
        }
        $this->audit->log('tracking.updated');

        return back()->with('status', 'Tracking settings saved.');
    }

    /** Queues a test Purchase event for the signed-in admin's test identity; with META_TEST_EVENT_CODE set it appears under Test events in Meta. */
    public function test(Request $request): RedirectResponse
    {
        $data = $request->validate(['platform' => ['required', 'in:meta,tiktok,x'], 'email' => ['required', 'email']]);
        $p = $data['platform'];
        TrackingEvent::query()->create(['event_uuid' => (string) Str::uuid(), 'platform' => $p, 'event' => 'purchase', 'status' => 'queued', 'payload' => [
            'event' => 'purchase', 'time' => time(), 'url' => url('/'), 'value_usd_cents' => 100, 'currency' => 'USD', 'test' => true,
            'user' => ['em' => $this->tracking->hash($data['email']), 'ip' => $request->ip(), 'ua' => (string) $request->userAgent()],
        ]]);
        FlushTrackingEvents::dispatch()->onQueue('tracking');
        $this->audit->log('tracking.test_sent', null, [], ['platform' => $p]);

        return back()->with('status', 'Test event queued for '.config("tracking.platforms.$p.name").'. Check the list below in a minute (the queue worker must be running).');
    }
}
