<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SetupChecklist;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class SetupController extends Controller
{
    public function index(SetupChecklist $setup): View
    {
        $items = collect($setup->items(auth('admin')->user()))->map(function (array $i) {
            $i['url'] = $i['route'] && Route::has($i['route']) ? route($i['route'], [], false) : null;

            return $i;
        })->all();

        return view('admin.setup', ['items' => $items]);
    }
}
