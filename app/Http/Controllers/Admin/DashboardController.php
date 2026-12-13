<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SiteMedia;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\SetupChecklist;
use App\Services\BrandingService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(SetupChecklist $setup, BrandingService $branding): View
    {
        $admin = auth('admin')->user();
        $items = $setup->items($admin);

        return view('admin.dashboard', [
            'stats' => [
                'customers' => User::query()->count(),
                'new_week' => User::query()->where('created_at', '>=', now()->subDays(7))->count(),
                'open_tickets' => SupportTicket::query()->whereIn('status', ['open', 'pending'])->count(),
                'unread_tickets' => SupportTicket::query()->where('admin_unread', '>', 0)->count(),
                'slots' => SiteMedia::query()->count(),
                'slots_filled' => SiteMedia::query()->whereNotNull('media_file_id')->count(),
                'todo' => collect($items)->where('status', 'todo')->count(),
            ],
            'todoItems' => collect($items)->whereIn('status', ['todo', 'warn'])->take(5)->values()->all(),
            'recent' => $admin->can('audit.view') ? AuditLog::query()->latest('created_at')->limit(8)->get() : collect(),
            'admin' => $admin,
            'brand' => $branding->all(), 
        ]);
    }
}