<?php

namespace App\Policies;

use App\Models\Exercici;
use App\Models\User;

class ExerciciPolicy
{
    public function update(User $user, Exercici $exercici): bool
    {
        return $user->id === $exercici->user_id;
    }

    public function delete(User $user, Exercici $exercici): bool
    {
        return $user->id === $exercici->user_id;
    }
}