<?php

namespace App\Policies;

use App\Models\Resident;
use App\Models\User;

class ResidentPolicy
{
    public function view(User $user, Resident $resident): bool
    {
        return $user->hasAnyRole(['super-admin', 'property-manager', 'staff'])
            || $resident->user_id === $user->id;
    }
}
