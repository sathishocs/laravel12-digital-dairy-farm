<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\MilkSale;
use Illuminate\Auth\Access\HandlesAuthorization;

class MilkSalePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MilkSale');
    }

    public function view(AuthUser $authUser, MilkSale $milkSale): bool
    {
        return $authUser->can('View:MilkSale');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MilkSale');
    }

    public function update(AuthUser $authUser, MilkSale $milkSale): bool
    {
        return $authUser->can('Update:MilkSale');
    }

    public function delete(AuthUser $authUser, MilkSale $milkSale): bool
    {
        return $authUser->can('Delete:MilkSale');
    }

}