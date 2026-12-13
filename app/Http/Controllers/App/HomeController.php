<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $hasFile = $user->mediaFiles()->where('status', 'ready')->exists();

        $steps = [
            ['title' => __('Verify your email'), 'text' => __('Confirm your address so you never lose access.'), 'done' => $user->hasVerifiedEmail(), 'icon' => 'mail', 'url' => route('verification.notice', [], false)],
            ['title' => __('Upload your first file'), 'text' => __('Add a product photo, a video or an audio file to your library.'), 'done' => $hasFile, 'icon' => 'upload', 'url' => route('app.library.index', [], false)],
            ['title' => __('Explore the tools'), 'text' => __('See everything Pagezo can create for you.'), 'done' => false, 'icon' => 'sparkles', 'url' => route('app.tools.index', [], false)],
            ['title' => __('Secure your account'), 'text' => __('Turn on two-factor authentication.'), 'done' => $user->hasTwoFactor(), 'icon' => 'shield-check', 'url' => route('app.settings.security', [], false)],
        ];

        return view('app.home', [
            'user' => $user,
            'steps' => $steps,
            'tools' => Tool::query()->where('active', true)->orderBy('sort')->limit(8)->get(),
            'files' => $user->mediaFiles()->where('status', 'ready')->latest()->limit(6)->get(),
        ]);
    }
}
