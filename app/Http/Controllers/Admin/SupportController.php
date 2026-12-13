<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\CannedReply;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Notifications\Support\TicketReplyNotification;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportController extends Controller
{
    private const STATUSES = ['open', 'pending', 'resolved', 'closed'];

    public function __construct(private readonly AuditLogger $audit) {}

    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), self::STATUSES, true) ? $request->query('status') : null;
        $mine = $request->boolean('mine');
        $admin = $request->user('admin');

        $tickets = SupportTicket::query()->with(['user:id,name,email', 'assignedAdmin:id,name'])
            ->when($status, fn ($w) => $w->where('status', $status), fn ($w) => $w->whereIn('status', ['open', 'pending']))
            ->when($mine, fn ($w) => $w->where('assigned_admin_id', $admin->getKey()))
            ->orderByDesc('admin_unread')->orderByDesc('last_message_at')->paginate(25)->withQueryString();

        return view('admin.support.index', [
            'tickets' => $tickets, 'status' => $status, 'mine' => $mine,
            'counts' => SupportTicket::query()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function show(SupportTicket $ticket): View
    {
        $ticket->load(['user', 'assignedAdmin', 'messages']);
        if ($ticket->admin_unread > 0) {
            $ticket->forceFill(['admin_unread' => 0])->save();
        }
        $authors = Admin::query()->whereIn('id', $ticket->messages->where('author_type', 'admin')->pluck('author_id')->filter()->unique())->pluck('name', 'id');

        return view('admin.support.show', [
            'ticket' => $ticket, 'authors' => $authors,
            'team' => Admin::query()->where('status', 'active')->orderBy('name')->get(['id', 'name']),
            'canned' => CannedReply::query()->where('active', true)->orderBy('sort')->get(['id', 'title', 'body']),
            'statuses' => self::STATUSES,
        ]);
    }

    public function reply(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:5000'], 'internal' => ['nullable', 'boolean'], 'resolve' => ['nullable', 'boolean']]);
        $admin = $request->user('admin');
        $internal = (bool) ($data['internal'] ?? false);

        $message = TicketMessage::query()->create([
            'support_ticket_id' => $ticket->getKey(), 'author_type' => 'admin', 'author_id' => $admin->getKey(),
            'body' => $data['body'], 'internal' => $internal,
        ]);

        if (! $internal) {
            $ticket->forceFill([
                'last_message_at' => now(),
                'user_unread' => $ticket->user_unread + 1,
                'first_response_at' => $ticket->first_response_at ?? now(),
                'status' => ! empty($data['resolve']) ? 'resolved' : 'pending',
                'resolved_at' => ! empty($data['resolve']) ? now() : $ticket->resolved_at,
                'assigned_admin_id' => $ticket->assigned_admin_id ?? $admin->getKey(),
            ])->save();
            $ticket->user->notify(new TicketReplyNotification($ticket, $message));
        }
        $this->audit->log($internal ? 'support.note_added' : 'support.replied', $ticket);

        return back()->with('status', $internal ? 'Internal note saved.' : 'Reply sent to the customer.');
    }

    public function status(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:'.implode(',', self::STATUSES)]]);
        $old = ['status' => $ticket->status];
        $ticket->forceFill(['status' => $data['status'], 'resolved_at' => in_array($data['status'], ['resolved', 'closed'], true) ? ($ticket->resolved_at ?? now()) : null])->save();
        $this->audit->log('support.status_changed', $ticket, $old, ['status' => $data['status']]);

        return back()->with('status', 'Status updated.');
    }

    public function assign(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $data = $request->validate(['admin_id' => ['nullable', 'uuid', 'exists:admins,id']]);
        $old = ['assigned_admin_id' => $ticket->assigned_admin_id];
        $ticket->forceFill(['assigned_admin_id' => $data['admin_id'] ?? null])->save();
        $this->audit->log('support.assigned', $ticket, $old, ['assigned_admin_id' => $data['admin_id'] ?? null]);

        return back()->with('status', 'Assignment updated.');
    }

    public function canned(): JsonResponse
    {
        return response()->json(['replies' => CannedReply::query()->where('active', true)->orderBy('sort')->get(['id', 'title', 'body'])]);
    }
}
