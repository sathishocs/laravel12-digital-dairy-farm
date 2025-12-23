<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Medicen;
use Illuminate\Auth\Access\HandlesAuthorization;

class MedicenPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Medicen');
    }

    public function view(AuthUser $authUser, Medicen $medicen): bool
    {
        return $authUser->can('View:Medicen');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Medicen');
    }

    public function update(AuthUser $authUser, Medicen $medicen): bool
    {
        return $authUser->can('Update:Medicen');
    }

    public function delete(AuthUser $authUser, Medicen $medicen): bool
    {
        return $authUser->can('Delete:Medicen');
    }

}