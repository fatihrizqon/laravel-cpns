<?php

namespace App\Policies;

use App\Models\Attempt;
use App\Models\User;

class AttemptPolicy
{
    /** Attempt hanya boleh diakses pemiliknya. */
    public function view(User $user, Attempt $attempt): bool
    {
        return $attempt->user_id === $user->id;
    }

    public function update(User $user, Attempt $attempt): bool
    {
        return $attempt->user_id === $user->id;
    }
}
