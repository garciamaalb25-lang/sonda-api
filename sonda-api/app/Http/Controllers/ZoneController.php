<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreZoneRequest;
use App\Http\Requests\UpdateZoneRequest;
use App\Http\Resources\ZoneResource;
use App\Models\Zone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ZoneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Zone::class);

        return ZoneResource::collection(Zone::latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreZoneRequest $request): JsonResponse
    {
        Gate::authorize('create', Zone::class);

        $zone = Zone::create($request->validated());

        return (new ZoneResource($zone))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Zone $zone): ZoneResource
    {
        Gate::authorize('view', $zone);

        return new ZoneResource($zone);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateZoneRequest $request, Zone $zone): ZoneResource
    {
        Gate::authorize('update', $zone);

        $zone->update($request->validated());

        return new ZoneResource($zone->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Zone $zone): Response
    {
        Gate::authorize('delete', $zone);

        $zone->delete();

        return response()->noContent();
    }
}
