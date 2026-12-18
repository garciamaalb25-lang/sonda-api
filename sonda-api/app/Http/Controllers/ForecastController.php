<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreForecastRequest;
use App\Http\Requests\UpdateForecastRequest;
use App\Http\Resources\ForecastResource;
use App\Models\Forecast;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ForecastController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Forecast::class);

        return ForecastResource::collection(Forecast::with(['zone', 'tides'])->latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreForecastRequest $request): JsonResponse
    {
        Gate::authorize('create', Forecast::class);

        $forecast = Forecast::create($request->validated());

        return (new ForecastResource($forecast))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Forecast $forecast): ForecastResource
    {
        Gate::authorize('view', $forecast);

        return new ForecastResource($forecast);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateForecastRequest $request, Forecast $forecast): ForecastResource
    {
        Gate::authorize('update', $forecast);

        $forecast->update($request->validated());

        return new ForecastResource($forecast->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Forecast $forecast): Response
    {
        Gate::authorize('delete', $forecast);

        $forecast->delete();

        return response()->noContent();
    }
}
