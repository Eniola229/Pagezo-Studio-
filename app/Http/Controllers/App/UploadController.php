<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;

class UploadController extends Controller
{
    use HandlesUploads;

    protected function owner(): Model
    {
        return request()->user();
    }

    protected function uploadRoutePrefix(): string
    {
        return 'app.uploads';
    }

    protected function allowedPurposes(): array
    {
        return ['library'];
    }
}
