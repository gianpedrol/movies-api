<?php

namespace App\Policies;

use App\Models\Movie;
use App\Models\User;

class MoviePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function update(User $user, Movie $movie)
    {
        return $movie->created_by == $user->id;
    }

    public function delete(User $user, Movie $movie)
    {
        return $movie->created_by == $user->id;
    }
}
