<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\FoodExpense;
use Illuminate\Auth\Access\HandlesAuthorization;

class FoodExpensePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FoodExpense');
    }

    public function view(AuthUser $authUser, FoodExpense $foodExpense): bool
    {
        return $authUser->can('View:FoodExpense');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FoodExpense');
    }

    public function update(AuthUser $authUser, FoodExpense $foodExpense): bool
    {
        return $authUser->can('Update:FoodExpense');
    }

    public function delete(AuthUser $authUser, FoodExpense $foodExpense): bool
    {
        return $authUser->can('Delete:FoodExpense');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:FoodExpense');
    }

}