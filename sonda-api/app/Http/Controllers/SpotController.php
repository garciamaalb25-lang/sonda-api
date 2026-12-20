<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSpotRequest;
use App\Http\Requests\UpdateSpotRequest;
use App\Http\Resources\SpotResource;
use App\Models\Spot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class SpotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Spot::class);

        return SpotResource::collection(Spot::with('zone')->latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSpotRequest $request): JsonResponse
    {
        Gate::authorize('create', Spot::class);

        $data = $request->validated();
        $data['validated'] = $request->user()->isAdmin() ? ($data['validated'] ?? false) : false;

        $spot = $request->user()->spots()->create($data);

        return (new SpotResource($spot))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Spot $spot): SpotResource
    {
        Gate::authorize('view', $spot);

        return new SpotResource($spot);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSpotRequest $request, Spot $spot): SpotResource
    {
        Gate::authorize('update', $spot);

        $data = $request->validated();

        if (! $request->user()->isAdmin()) {
            unset($data['validated']);
        }

        $spot->update($data);

        return new SpotResource($spot->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Spot $spot): Response
    {
        Gate::authorize('delete', $spot);

        $spot->delete();

        return response()->noContent();
    }
}
