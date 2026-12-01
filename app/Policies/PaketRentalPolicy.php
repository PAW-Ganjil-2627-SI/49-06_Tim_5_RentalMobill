<?php

namespace App\Policies;

use App\Models\PaketRental;
use App\Models\User;

class PaketRentalPolicy
{
    public function update(User $user, PaketRental $paketRental): bool
    {
        return in_array($user->role, ['admin', 'staff'], true);
    }

    public function delete(User $user, PaketRental $paketRental): bool
    {
        return $user->role === 'admin';
    }
}