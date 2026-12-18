<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLicenseRequest;
use App\Http\Requests\UpdateLicenseRequest;
use App\Http\Resources\LicenseResource;
use App\Models\License;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class LicenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', License::class);

        return LicenseResource::collection($request->user()->isAdmin()
            ? License::latest()->get()
            : $request->user()->licenses()->latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLicenseRequest $request): JsonResponse
    {
        Gate::authorize('create', License::class);

        $license = License::create($request->validated());

        return (new LicenseResource($license))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(License $license): LicenseResource
    {
        Gate::authorize('view', $license);

        return new LicenseResource($license);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLicenseRequest $request, License $license): LicenseResource
    {
        Gate::authorize('update', $license);

        $license->update($request->validated());

        return new LicenseResource($license->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(License $license): Response
    {
        Gate::authorize('delete', $license);

        $license->delete();

        return response()->noContent();
    }
}
