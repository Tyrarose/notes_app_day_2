<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Resources\NoteResource;
use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // return response()->json(Note::all());
        // return NoteResource::collection(Note::latest()->get());

        // $notes = Note::paginate(3);
        // return NoteResource::collection($notes);

        // $query = Note::latest();

        // if($request->has('search')){
        //     $searchTerm = $request->search;

        //     $query->where(function($q) use ($searchTerm){
        //         $q->where('title', 'like', "%{$searchTerm}%")
        //           ->orWhere('content', 'like', "%{$searchTerm}%");
        //     });
        // }

        // $notes = $query->paginate(100);
        // return NoteResource::collection($notes);

        // $teamId = $request->header('X-Team-ID');
        // $query = Note::where('team_id', $teamId)->latest();

        $this->authorize('viewAny', Note::class);

        $teamId = getPermissionsTeamId();
        $query = Note::where('team_id', $teamId)->latest();


        if($request->has('search')){
            $searchTerm = $request->search;

            $query->where(function($q) use ($searchTerm){
                $q->where('title', 'like', "%{$searchTerm}%")
                ->orWhere('content', 'like', "%{$searchTerm}%");
            });
        }

        return NoteResource::collection($query->paginate(10));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNoteRequest  $request)
    {
        // $validated = $request->validate([
        //     'title' => 'required|string|max:255',
        //     'content' => 'required|string',
        // ]);
        // $note = Note::create($validated);
        // return response()->json($note, 201);

        // $note = Note::create($request->validated());
        // return new NoteResource($note);

        $note = $request->user()->notes()->create([
            ...$request->validated(),
            'team_id' => getPermissionsTeamId()
        ]);
        return new NoteResource($note);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $hashId)
    {
        // return response()->json($note);

        // return new NoteResource($note);

        $note = Note::findByHashOrFail($hashId);
        $this->authorize('view', $note);
        return new NoteResource($note);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreNoteRequest $request, string $hashId)
    {
        // $validated = $request->validate([
        //     'title' => 'required|string|max:255',
        //     'content' => 'required|string',
        // ]);
        // $note->update($validated);
        // return response()->json( $note);


        // $note->update($request->validated());
        // return new NoteResource($note);

        $note = Note::findByHashOrFail($hashId);
        $this->authorize('update', $note);
        $note->update($request->validated());
        return response()->json(['message' => 'Note updated!']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $hashId)
    {
        $note = Note::findByHashOrFail($hashId);
        $this->authorize('delete', $note);
        $note->delete();
        return response()->json(['message' => 'Note soft deleted']);
    }
}
