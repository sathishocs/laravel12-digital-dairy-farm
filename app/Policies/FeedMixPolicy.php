<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\FeedMix;
use Illuminate\Auth\Access\HandlesAuthorization;

class FeedMixPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FeedMix');
    }

    public function view(AuthUser $authUser, FeedMix $feedMix): bool
    {
        return $authUser->can('View:FeedMix');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FeedMix');
    }

    public function update(AuthUser $authUser, FeedMix $feedMix): bool
    {
        return $authUser->can('Update:FeedMix');
    }

    public function delete(AuthUser $authUser, FeedMix $feedMix): bool
    {
        return $authUser->can('Delete:FeedMix');
    }

}