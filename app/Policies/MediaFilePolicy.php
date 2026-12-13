<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Admin;
use App\Models\MediaFile;
use Illuminate\Contracts\Auth\Authenticatable;

class MediaFilePolicy
{
    private function owns(Authenticatable $user, MediaFile $file): bool
    {
        $type = $user instanceof Admin ? 'admin' : 'user';

        return $file->owner_type === $type && $file->owner_id === $user->getAuthIdentifier();
    }

    public function view(Authenticatable $user, MediaFile $file): bool
    {
        return $this->owns($user, $file) || ($user instanceof Admin && $user->can('media.manage'));
    }

    public function delete(Authenticatable $user, MediaFile $file): bool
    {
        return $this->view($user, $file);
    }

    public function upload(Authenticatable $user, MediaFile $file): bool
    {
        return $this->owns($user, $file);
    }
}
