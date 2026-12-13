<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;

class UploadController extends Controller
{
    use HandlesUploads;

    protected function owner(): Model
    {
        return auth('admin')->user();
    }

    protected function uploadRoutePrefix(): string
    {
        return 'admin.uploads';
    }

    protected function allowedPurposes(): array
    {
        return ['library', 'site', 'branding', 'template'];
    }
}
