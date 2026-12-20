<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdRequest;
use App\Http\Requests\UpdateAdRequest;
use App\Http\Resources\AdResource;
use App\Models\Ad;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class AdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Ad::class);

        return AdResource::collection(Ad::with('photos')->latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdRequest $request): JsonResponse
    {
        Gate::authorize('create', Ad::class);

        $ad = $request->user()->ads()->create($request->validated());

        return (new AdResource($ad))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ad $ad): AdResource
    {
        Gate::authorize('view', $ad);

        return new AdResource($ad);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdRequest $request, Ad $ad): AdResource
    {
        Gate::authorize('update', $ad);

        $ad->update($request->validated());

        return new AdResource($ad->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ad $ad): Response
    {
        Gate::authorize('delete', $ad);

        $ad->delete();

        return response()->noContent();
    }
}
