<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isHr();
    }

    public function view(User $user, Employee $employee): bool
    {
        return $user->isHr() || $employee->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isHr();
    }

    public function update(User $user, Employee $employee): bool
    {
        return $user->isHr();
    }

    public function updateSelf(User $user, Employee $employee): bool
    {
        return $employee->user_id === $user->id && in_array($user->role, ['employee', 'manager'], true);
    }

    public function delete(User $user, Employee $employee): bool
    {
        return $user->isHr();
    }
}
