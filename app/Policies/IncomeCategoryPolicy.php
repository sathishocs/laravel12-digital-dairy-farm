<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\IncomeCategory;
use Illuminate\Auth\Access\HandlesAuthorization;

class IncomeCategoryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:IncomeCategory');
    }

    public function view(AuthUser $authUser, IncomeCategory $incomeCategory): bool
    {
        return $authUser->can('View:IncomeCategory');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:IncomeCategory');
    }

    public function update(AuthUser $authUser, IncomeCategory $incomeCategory): bool
    {
        return $authUser->can('Update:IncomeCategory');
    }

    public function delete(AuthUser $authUser, IncomeCategory $incomeCategory): bool
    {
        return $authUser->can('Delete:IncomeCategory');
    }

}