<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Food;
use Illuminate\Auth\Access\HandlesAuthorization;

class FoodPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Food');
    }

    public function view(AuthUser $authUser, Food $food): bool
    {
        return $authUser->can('View:Food');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Food');
    }

    public function update(AuthUser $authUser, Food $food): bool
    {
        return $authUser->can('Update:Food');
    }

    public function delete(AuthUser $authUser, Food $food): bool
    {
        return $authUser->can('Delete:Food');
    }

}