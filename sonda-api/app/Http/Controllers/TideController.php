<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTideRequest;
use App\Http\Requests\UpdateTideRequest;
use App\Http\Resources\TideResource;
use App\Models\Tide;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class TideController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Tide::class);

        return TideResource::collection(Tide::latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTideRequest $request): JsonResponse
    {
        Gate::authorize('create', Tide::class);

        $tide = Tide::create($request->validated());

        return (new TideResource($tide))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tide $tide): TideResource
    {
        Gate::authorize('view', $tide);

        return new TideResource($tide);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTideRequest $request, Tide $tide): TideResource
    {
        Gate::authorize('update', $tide);

        $tide->update($request->validated());

        return new TideResource($tide->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tide $tide): Response
    {
        Gate::authorize('delete', $tide);

        $tide->delete();

        return response()->noContent();
    }
}
