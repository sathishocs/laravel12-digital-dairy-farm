<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\MedicenAdd;
use Illuminate\Auth\Access\HandlesAuthorization;

class MedicenAddPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MedicenAdd');
    }

    public function view(AuthUser $authUser, MedicenAdd $medicenAdd): bool
    {
        return $authUser->can('View:MedicenAdd');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MedicenAdd');
    }

    public function update(AuthUser $authUser, MedicenAdd $medicenAdd): bool
    {
        return $authUser->can('Update:MedicenAdd');
    }

    public function delete(AuthUser $authUser, MedicenAdd $medicenAdd): bool
    {
        return $authUser->can('Delete:MedicenAdd');
    }

}