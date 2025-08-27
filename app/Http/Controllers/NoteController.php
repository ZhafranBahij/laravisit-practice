<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = Note::query()
            ->whereAny([
                'title',
                'description'
            ], 'like', "%{$request->search}%")
            ->latest()
            ->paginate(10);



        // $data->visit();

        return view('note.index', compact('data'));
    }

    public function visitor()
    {
        dd([
            Note::withTotalVisitCount()->latest()->first()->visit_count_total,
            Note::popularAllTime()->get()->toArray(),
            Note::popularToday()->get()->toArray(),
            Note::popularLastDays(10)->get()->toArray(),
            // Note::get()->first()->visits->first()->present()->ip,
            // Note::first()->visits->first()->present()->user,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('note.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNoteRequest $request)
    {
        // dd($request);
        $validate = $request->validated();
        Note::create($validate);
        return to_route('note.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Note $note)
    {
        $data = $note;

        $data->visit()
            ->customInterval(now()->addSecond()) // If user visit again in the next 1 second, it will counted as a new visit.
            ->withIp() // Store visitor IP address.
            ->withSession() // Store visitor session.
            ->withUser(); // Store visitor user.

        // dd([
        //     $data->visits->first()->present()->ip,
        //     $data->visits->first()->present()->user
        // ]);

        return view('note.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Note $note)
    {
        $data = $note;

        $data->visit()
            ->customInterval(now()->addSecond()) // If user visit again in the next 1 second, it will counted as a new visit.
            ->withIp() // Store visitor IP address.
            ->withSession() // Store visitor session.
            ->withUser(); // Store visitor user.

        return view('note.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNoteRequest $request, Note $note)
    {
        $validate = $request->validated();
        $note->update($validate);
        return to_route('note.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        $note->delete();
        return to_route('note.index');
    }
}
