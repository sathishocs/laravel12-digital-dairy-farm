<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\MilkAdd;
use Illuminate\Auth\Access\HandlesAuthorization;

class MilkAddPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MilkAdd');
    }

    public function view(AuthUser $authUser, MilkAdd $milkAdd): bool
    {
        return $authUser->can('View:MilkAdd');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MilkAdd');
    }

    public function update(AuthUser $authUser, MilkAdd $milkAdd): bool
    {
        return $authUser->can('Update:MilkAdd');
    }

    public function delete(AuthUser $authUser, MilkAdd $milkAdd): bool
    {
        return $authUser->can('Delete:MilkAdd');
    }

}