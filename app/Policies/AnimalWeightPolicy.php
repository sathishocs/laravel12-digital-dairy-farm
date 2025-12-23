<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\AnimalWeight;
use Illuminate\Auth\Access\HandlesAuthorization;

class AnimalWeightPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AnimalWeight');
    }

    public function view(AuthUser $authUser, AnimalWeight $animalWeight): bool
    {
        return $authUser->can('View:AnimalWeight');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AnimalWeight');
    }

    public function update(AuthUser $authUser, AnimalWeight $animalWeight): bool
    {
        return $authUser->can('Update:AnimalWeight');
    }

    public function delete(AuthUser $authUser, AnimalWeight $animalWeight): bool
    {
        return $authUser->can('Delete:AnimalWeight');
    }

}