<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Salarie;
use Illuminate\Auth\Access\HandlesAuthorization;

class SalariePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Salarie');
    }

    public function view(AuthUser $authUser, Salarie $salarie): bool
    {
        return $authUser->can('View:Salarie');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Salarie');
    }

    public function update(AuthUser $authUser, Salarie $salarie): bool
    {
        return $authUser->can('Update:Salarie');
    }

    public function delete(AuthUser $authUser, Salarie $salarie): bool
    {
        return $authUser->can('Delete:Salarie');
    }

}