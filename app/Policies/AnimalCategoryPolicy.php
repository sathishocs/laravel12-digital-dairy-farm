<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\AnimalCategory;
use Illuminate\Auth\Access\HandlesAuthorization;

class AnimalCategoryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AnimalCategory');
    }

    public function view(AuthUser $authUser, AnimalCategory $animalCategory): bool
    {
        return $authUser->can('View:AnimalCategory');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AnimalCategory');
    }

    public function update(AuthUser $authUser, AnimalCategory $animalCategory): bool
    {
        return $authUser->can('Update:AnimalCategory');
    }

    public function delete(AuthUser $authUser, AnimalCategory $animalCategory): bool
    {
        return $authUser->can('Delete:AnimalCategory');
    }

}