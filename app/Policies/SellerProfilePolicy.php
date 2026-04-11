<?php

namespace App\Policies;

use App\Models\SellerProfile;
use App\Models\User;

class SellerProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, SellerProfile $sellerProfile): bool
    {
        return $user->isAdmin() || $sellerProfile->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, SellerProfile $sellerProfile): bool
    {
        return $user->isAdmin() || $sellerProfile->user_id === $user->id;
    }

    public function delete(User $user, SellerProfile $sellerProfile): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, SellerProfile $sellerProfile): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, SellerProfile $sellerProfile): bool
    {
        return $user->isAdmin();
    }
}
