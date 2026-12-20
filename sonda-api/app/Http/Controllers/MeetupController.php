<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMeetupRequest;
use App\Http\Requests\UpdateMeetupRequest;
use App\Http\Resources\MeetupResource;
use App\Models\Meetup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class MeetupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Meetup::class);

        return MeetupResource::collection(Meetup::withCount('participants')->latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMeetupRequest $request): JsonResponse
    {
        Gate::authorize('create', Meetup::class);

        $meetup = $request->user()->meetups()->create($request->validated());
        $meetup->participants()->attach($request->user()->id);

        return (new MeetupResource($meetup))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Meetup $meetup): MeetupResource
    {
        Gate::authorize('view', $meetup);

        return new MeetupResource($meetup);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMeetupRequest $request, Meetup $meetup): MeetupResource
    {
        Gate::authorize('update', $meetup);

        $meetup->update($request->validated());

        return new MeetupResource($meetup->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meetup $meetup): Response
    {
        Gate::authorize('delete', $meetup);

        $meetup->delete();

        return response()->noContent();
    }

    /**
     * Join the authenticated user to the meetup.
     */
    public function join(Request $request, Meetup $meetup): JsonResponse
    {
        Gate::authorize('create', Meetup::class);

        abort_if($meetup->status !== 'abierta', Response::HTTP_CONFLICT, 'La quedada no está abierta.');
        abort_if($meetup->participants()->whereKey($request->user()->id)->exists(), Response::HTTP_CONFLICT, 'Ya estás apuntado.');
        abort_if($meetup->participants()->count() >= $meetup->max_participants, Response::HTTP_CONFLICT, 'La quedada está completa.');

        $meetup->participants()->attach($request->user()->id);

        return (new MeetupResource($meetup->loadCount('participants')))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Remove the authenticated user from the meetup.
     */
    public function leave(Request $request, Meetup $meetup): Response
    {
        $meetup->participants()->detach($request->user()->id);

        return response()->noContent();
    }
}
