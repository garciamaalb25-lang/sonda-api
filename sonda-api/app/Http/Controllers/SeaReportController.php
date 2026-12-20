<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSeaReportRequest;
use App\Http\Requests\UpdateSeaReportRequest;
use App\Http\Resources\SeaReportResource;
use App\Models\SeaReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class SeaReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', SeaReport::class);

        return SeaReportResource::collection(SeaReport::latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSeaReportRequest $request): JsonResponse
    {
        Gate::authorize('create', SeaReport::class);

        $seaReport = $request->user()->seaReports()->create($request->validated());

        return (new SeaReportResource($seaReport))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(SeaReport $seaReport): SeaReportResource
    {
        Gate::authorize('view', $seaReport);

        return new SeaReportResource($seaReport);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSeaReportRequest $request, SeaReport $seaReport): SeaReportResource
    {
        Gate::authorize('update', $seaReport);

        $seaReport->update($request->validated());

        return new SeaReportResource($seaReport->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SeaReport $seaReport): Response
    {
        Gate::authorize('delete', $seaReport);

        $seaReport->delete();

        return response()->noContent();
    }
}
