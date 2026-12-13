<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

class ProjectsController extends Controller
{
    /** Projects are created by the tools, which arrive from Phase 3. Until then this is an honest empty state. */
    public function index()
    {
        return view('app.projects');
    }
}
