<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Backs the Ctrl K palette. Only searches what the signed-in admin is allowed to open. */
class SearchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $admin = $request->user('admin');
        $out = [];

        // Quick links, always available, filtered by the query and by permission.
        foreach (config('admin_nav') as $group) {
            foreach ($group['items'] as $item) {
                if ($item['permission'] && ! $admin->can($item['permission'])) {
                    continue;
                }
                if ($q === '' || stripos($item['label'], $q) !== false) {
                    $out[] = ['title' => $item['label'], 'url' => route($item['route'], [], false), 'group' => 'Go to'];
                }
            }
        }
        $out = array_slice($out, 0, 8);

        if (mb_strlen($q) >= 2) {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $q).'%';

            if ($admin->can('customers.view')) {
                User::query()->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like))->limit(5)->get(['id', 'name', 'email'])
                    ->each(function (User $u) use (&$out) {
                        $out[] = ['title' => $u->name.' ('.$u->email.')', 'url' => route('admin.customers.show', $u, false), 'group' => 'Customers'];
                    });
            }
            if ($admin->can('support.reply')) {
                SupportTicket::query()->where('subject', 'like', $like)->latest('last_message_at')->limit(5)->get(['id', 'subject'])
                    ->each(function (SupportTicket $t) use (&$out) {
                        $out[] = ['title' => $t->subject, 'url' => route('admin.support.show', $t, false), 'group' => 'Support'];
                    });
            }
            if ($admin->can('admins.manage')) {
                Admin::query()->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like))->limit(3)->get(['id', 'name', 'email'])
                    ->each(function (Admin $a) use (&$out) {
                        $out[] = ['title' => $a->name.' ('.$a->email.')', 'url' => route('admin.admins.index', [], false), 'group' => 'Admin team'];
                    });
            }
        }

        return response()->json(['results' => $out]);
    }
}
