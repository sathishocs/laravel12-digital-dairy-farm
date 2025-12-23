<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\FoodAdd;
use Illuminate\Auth\Access\HandlesAuthorization;

class FoodAddPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FoodAdd');
    }

    public function view(AuthUser $authUser, FoodAdd $foodAdd): bool
    {
        return $authUser->can('View:FoodAdd');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FoodAdd');
    }

    public function update(AuthUser $authUser, FoodAdd $foodAdd): bool
    {
        return $authUser->can('Update:FoodAdd');
    }

    public function delete(AuthUser $authUser, FoodAdd $foodAdd): bool
    {
        return $authUser->can('Delete:FoodAdd');
    }

}