<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Tool;

class ToolsController extends Controller
{
    public function index()
    {
        $groups = [
            'photo' => __('Photo studio'),
            'video' => __('Video studio'),
            'clip' => __('Clip and caption'),
            'record' => __('Record and polish'),
        ];

        $tools = Tool::query()->where('active', true)->orderBy('sort')->get()->groupBy('category');

        return view('app.tools', ['groups' => $groups, 'tools' => $tools]);
    }
}
