<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessWebhookEvent;
use App\Models\WebhookEvent;
use App\Services\Billing\WebhookVerifier;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Receives Bachs events: verify, store once, answer 200 fast, process in the queue. No session, no CSRF (see routes/web.php). */
class BachsWebhookController extends Controller
{
    public function __invoke(Request $request, WebhookVerifier $verifier): Response
    {
        $raw = $request->getContent();
        $ok = $verifier->verify($raw, $request->header('X-Bachs-Signature-V2'), $request->header('X-Bachs-Timestamp'), $request->header('X-Bachs-Signature'), (string) config('billing.bachs.webhook_secret'));
        if (! $ok) {
            return response('invalid signature', 400);
        }
        $body = json_decode($raw, true);
        if (! is_array($body) || empty($body['id']) || empty($body['type'])) {
            return response('bad payload', 400);
        }

        try {
            $event = WebhookEvent::query()->create(['provider' => 'bachs', 'event_id' => (string) $body['id'], 'type' => (string) $body['type'], 'payload' => $raw, 'status' => 'received']);
        } catch (QueryException $e) {
            return response('duplicate', 200); // already stored: Bachs delivers at least once
        }
        ProcessWebhookEvent::dispatch($event->getKey())->onQueue('webhooks');

        return response('ok', 200);
    }
}
