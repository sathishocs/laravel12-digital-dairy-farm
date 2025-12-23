<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\MedicenExpense;
use Illuminate\Auth\Access\HandlesAuthorization;

class MedicenExpensePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MedicenExpense');
    }

    public function view(AuthUser $authUser, MedicenExpense $medicenExpense): bool
    {
        return $authUser->can('View:MedicenExpense');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MedicenExpense');
    }

    public function update(AuthUser $authUser, MedicenExpense $medicenExpense): bool
    {
        return $authUser->can('Update:MedicenExpense');
    }

    public function delete(AuthUser $authUser, MedicenExpense $medicenExpense): bool
    {
        return $authUser->can('Delete:MedicenExpense');
    }

}