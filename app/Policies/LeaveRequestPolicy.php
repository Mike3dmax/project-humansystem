<?php

namespace App\Policies;

use App\Models\User;

class LeaveRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'employee']);
    }

    public function view(User $user): bool
    {
        return in_array($user->role, ['admin', 'employee']);
    }

    public function create(User $user): bool
    {
        return $user->role === 'employee';
    }

    public function approve(User $user): bool
    {
        return $user->role === 'admin';
    }
}
