<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Cow;
use Illuminate\Auth\Access\HandlesAuthorization;

class CowPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Cow');
    }

    public function view(AuthUser $authUser, Cow $cow): bool
    {
        return $authUser->can('View:Cow');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Cow');
    }

    public function update(AuthUser $authUser, Cow $cow): bool
    {
        return $authUser->can('Update:Cow');
    }

    public function delete(AuthUser $authUser, Cow $cow): bool
    {
        return $authUser->can('Delete:Cow');
    }

    public function detailsTracking(AuthUser $authUser, Cow $cow): bool
    {
        return $authUser->can('DetailsTracking:Cow');
    }

}