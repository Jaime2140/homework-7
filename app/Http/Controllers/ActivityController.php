<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Subject;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('activities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'type' => 'required',
            'score' => 'required|numeric',
            'date' => 'required|date',
            'comment' => 'nullable'
        ]);

        Activity::create($data);

        return redirect()->route('subjects.show', $request->subject_id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Activity $activity)
    {
        // Retornamos la vista enviando los datos de la actividad
        return view('activities.edit', compact('activity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Activity $activity)
    {
        $data = $request->validate([
            'type' => 'required',
            'score' => 'required|numeric|min:0|max:10',
            'date' => 'required|date',
            'comment' => 'nullable'
        ]);

        $activity->update($data);

        // Al terminar, regresamos a la pantalla de la materia a la que pertenece la nota
        return redirect()->route('subjects.show', $activity->subject_id)
                        ->with('success', 'Calificación actualizada');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Activity $activity)
    {
        $subjectId = $activity->subject_id;
        $activity->delete();
        return redirect()->route('subjects.show', $subjectId)
                        ->with('success', 'Actividad eliminada correctamente');
    }
}
