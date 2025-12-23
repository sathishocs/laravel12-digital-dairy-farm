<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Vaccine;
use Illuminate\Auth\Access\HandlesAuthorization;

class VaccinePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Vaccine');
    }

    public function view(AuthUser $authUser, Vaccine $vaccine): bool
    {
        return $authUser->can('View:Vaccine');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Vaccine');
    }

    public function update(AuthUser $authUser, Vaccine $vaccine): bool
    {
        return $authUser->can('Update:Vaccine');
    }

    public function delete(AuthUser $authUser, Vaccine $vaccine): bool
    {
        return $authUser->can('Delete:Vaccine');
    }

}