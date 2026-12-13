<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\HelpArticle;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** JSON endpoints for the support panel (public/assets/js/support.js). */
class SupportController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q'));
        if (mb_strlen($q) < 2) {
            return response()->json(['results' => []]);
        }
        $like = '%'.addcslashes(mb_substr($q, 0, 80), '%_\\').'%';

        $results = HelpArticle::query()->with('category:id,slug')->where('active', true)
            ->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('summary', 'like', $like)->orWhere('body', 'like', $like))
            ->orderBy('sort')->limit(5)->get()
            ->map(fn ($a) => ['title' => $a->title, 'url' => site_url('/help/'.($a->category?->slug ?? 'general').'/'.$a->slug)])->values();

        return response()->json(['results' => $results]);
    }

    public function tickets(Request $request): JsonResponse
    {
        $tickets = $request->user()->tickets()->orderByDesc('last_message_at')->limit(20)->get()
            ->map(fn ($t) => ['id' => $t->getKey(), 'subject' => $t->subject, 'status' => $t->status]);

        return response()->json(['tickets' => $tickets]);
    }

    public function create(Request $request): JsonResponse
    {
        $data = $request->validate(['subject' => ['required', 'string', 'max:200'], 'body' => ['required', 'string', 'max:2000']]);
        $user = $request->user();

        // Stop one account from flooding the inbox with open conversations.
        abort_if($user->tickets()->whereIn('status', ['open', 'pending'])->count() >= 10, 429, __('You have several open conversations. Please wait for a reply first.'));

        $ticket = SupportTicket::query()->create([
            'user_id' => $user->getKey(),
            'subject' => $data['subject'],
            'status' => 'open',
            'country' => $user->country,
            'last_message_at' => now(),
            'admin_unread' => 1,
        ]);
        TicketMessage::query()->create(['support_ticket_id' => $ticket->getKey(), 'author_type' => 'user', 'author_id' => $user->getKey(), 'body' => $data['body']]);

        return response()->json(['id' => $ticket->getKey()], 201);
    }

    public function show(Request $request, SupportTicket $ticket): JsonResponse
    {
        abort_unless($request->user()->can('view', $ticket), 403);

        $messages = $ticket->messages()->where('internal', false)->get()->map(fn ($m) => [
            'from' => $m->author_type === 'user' ? 'user' : 'staff',
            'body' => $m->body,
            'time' => $m->created_at?->diffForHumans(),
        ]);
        if ($ticket->user_unread > 0) {
            $ticket->forceFill(['user_unread' => 0])->save();
        }

        return response()->json(['subject' => $ticket->subject, 'status' => $ticket->status, 'messages' => $messages]);
    }

    public function message(Request $request, SupportTicket $ticket): JsonResponse
    {
        abort_unless($request->user()->can('reply', $ticket), 403);
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);

        TicketMessage::query()->create(['support_ticket_id' => $ticket->getKey(), 'author_type' => 'user', 'author_id' => $request->user()->getKey(), 'body' => $data['body']]);
        $ticket->forceFill([
            'status' => 'open',
            'resolved_at' => null,
            'last_message_at' => now(),
            'admin_unread' => $ticket->admin_unread + 1,
        ])->save();

        return response()->json(['ok' => true], 201);
    }

    public function notifications(Request $request): JsonResponse
    {
        $items = $request->user()->notifications()->latest()->limit(20)->get()->map(function ($n) {
            $d = (array) $n->data;

            return ['title' => (string) ($d['title'] ?? __('Update')), 'body' => (string) ($d['body'] ?? $d['message'] ?? '')];
        })->filter(fn ($i) => $i['body'] !== '' || $i['title'] !== '')->values();

        return response()->json(['items' => $items]);
    }
}
