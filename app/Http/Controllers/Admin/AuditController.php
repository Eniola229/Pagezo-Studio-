<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $actor = in_array($request->query('actor'), ['admin', 'user', 'system'], true) ? $request->query('actor') : null;
        $from = $request->query('from');
        $to = $request->query('to');

        $logs = AuditLog::query()
            ->when($q !== '', function ($w) use ($q) {
                $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $q).'%';
                $w->where(fn ($x) => $x->where('action', 'like', $like)->orWhere('actor_label', 'like', $like)->orWhere('subject_type', 'like', $like));
            })
            ->when($actor, fn ($w) => $w->where('actor_type', $actor))
            ->when($from && strtotime((string) $from), fn ($w) => $w->where('created_at', '>=', date('Y-m-d 00:00:00', strtotime((string) $from))))
            ->when($to && strtotime((string) $to), fn ($w) => $w->where('created_at', '<=', date('Y-m-d 23:59:59', strtotime((string) $to))))
            ->latest('created_at')->paginate(40)->withQueryString();

        return view('admin.audit.index', ['logs' => $logs, 'q' => $q, 'actor' => $actor, 'from' => $from, 'to' => $to]);
    }
}
