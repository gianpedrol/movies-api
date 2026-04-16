<?php

namespace App\Http\Controllers\Movies;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMovieRequest;
use App\Http\Requests\UpdateMovieRequest;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use App\Services\MovieService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class MoviesController extends Controller
{
    public function __construct(
        protected MovieService $movieService
    ) {}

    public function index(Request $request)
    {
        $movies = $this->movieService->list($request->all());

        return MovieResource::collection($movies);
    }
    public function show(Movie $movie)
    {
        return new MovieResource($movie);
    }

    public function store(StoreMovieRequest $request)
    {

        $user = Auth::user();
        $movie = $this->movieService->create(
            $request->validated(),
            $user->id
        );

        return new MovieResource($movie);
    }
    public function update(UpdateMovieRequest $request, Movie $movie)
    {


        $this->authorize('update', $movie);

        $movie = $this->movieService->update(
            $movie,
            $request->validated()
        );

        return new MovieResource($movie);
    }
    public function destroy(Movie $movie)
    {
        $this->authorize('delete', $movie);

        $this->movieService->delete($movie);

        return response()->noContent();
    }
}
