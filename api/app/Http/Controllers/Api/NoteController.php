<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Resources\NoteResource;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // NoteController.php

    public function index(Request $request)
    {
        $this->authorize('viewAny', Note::class);
        $user = $request->user();
        $searchTerm = $request->query('search');

        $query = Note::query();

        if (! $user->hasRole('super-admin')) {
            $query->where('team_id', getPermissionsTeamId());
        }

        if ($searchTerm) {
            // Fuzzy search with Scout
            $notes = Note::search($searchTerm)
                ->where('team_id', getPermissionsTeamId())
                ->query(fn (Builder $builder) => $builder->take(100))
                ->paginate(20);
        } else {
            $notes = $query->latest()->paginate(20);
        }

        return NoteResource::collection($notes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNoteRequest $request)
    {
        $this->authorize('create', Note::class);

        $note = $request->user()->notes()->create([
            ...$request->validated(),
            'team_id' => getPermissionsTeamId(),
        ]);

        return (new NoteResource($note))
            ->additional(['message' => 'Note stored']);

    }

    /**
     * Display the specified resource.
     */
    public function show(Note $note)
    {
        $this->authorize('view', $note);

        return new NoteResource($note);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreNoteRequest $request, Note $note)
    {
        $this->authorize('update', $note);
        $note->update($request->validated());

        return (new NoteResource($note))
            ->additional(['message' => 'Note updated']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);
        $note->delete();

        return (new NoteResource($note))
            ->additional(['message' => 'Note soft deleted']);
    }
}
