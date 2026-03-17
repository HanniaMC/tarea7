<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Subject;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function create()
    {
        $subjects = Subject::all();
        return view('activities.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'type' => 'required|max:255',
            'grade' => 'required|numeric|min:0|max:100',
            'date' => 'required|date',
            'notes' => 'nullable',
        ]);

        Activity::create($request->all());

        return redirect()->route('subjects.show', $request->subject_id)
            ->with('success', 'Activity created successfully.');
    }

    public function edit(Activity $activity)
    {
        $subjects = Subject::all();
        return view('activities.edit', compact('activity', 'subjects'));
    }

    public function update(Request $request, Activity $activity)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'type' => 'required|max:255',
            'grade' => 'required|numeric|min:0|max:100',
            'date' => 'required|date',
            'notes' => 'nullable',
        ]);

        $activity->update($request->all());

        return redirect()->route('subjects.show', $request->subject_id)
            ->with('success', 'Activity updated successfully.');
    }

    public function destroy(Activity $activity)
    {
        $subjectId = $activity->subject_id;
        $activity->delete();

        return redirect()->route('subjects.show', $subjectId)
            ->with('success', 'Activity deleted successfully.');
    }
}