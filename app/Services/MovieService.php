<?php

namespace App\Services;

use App\Models\Movie;

class MovieService
{


    public function list(array $params)
    {
        $query = Movie::with('user');

        $data = ['release_year', 'title'];
        if (isset($params['order_by']) && in_array($params['order_by'], $data)) {
            $query->orderBy($params['order_by']);
        }

        return $query->paginate(10);
    }

    public function create(array $data, int $userId): Movie
    {
        return Movie::create([...$data, 'created_by' => $userId]);
    }

    public function update(Movie $movie, array $data): Movie
    {
        $movie->update($data);

        return $movie->fresh('user');
    }

    public function delete(Movie $movie): void
    {
        $movie->delete();
    }
}
