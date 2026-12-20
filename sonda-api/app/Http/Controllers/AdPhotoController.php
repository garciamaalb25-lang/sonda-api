<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdPhotoRequest;
use App\Http\Requests\UpdateAdPhotoRequest;
use App\Http\Resources\AdPhotoResource;
use App\Models\AdPhoto;
use App\Models\Ad;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class AdPhotoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', AdPhoto::class);

        return AdPhotoResource::collection(AdPhoto::latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdPhotoRequest $request): JsonResponse
    {
        Gate::authorize('create', AdPhoto::class);

        Gate::authorize('update', Ad::findOrFail($request->validated('ad_id')));

        $adPhoto = AdPhoto::create($request->validated());

        return (new AdPhotoResource($adPhoto))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(AdPhoto $adPhoto): AdPhotoResource
    {
        Gate::authorize('view', $adPhoto);

        return new AdPhotoResource($adPhoto);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdPhotoRequest $request, AdPhoto $adPhoto): AdPhotoResource
    {
        Gate::authorize('update', $adPhoto);

        $adPhoto->update($request->validated());

        return new AdPhotoResource($adPhoto->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdPhoto $adPhoto): Response
    {
        Gate::authorize('delete', $adPhoto);

        $adPhoto->delete();

        return response()->noContent();
    }
}
