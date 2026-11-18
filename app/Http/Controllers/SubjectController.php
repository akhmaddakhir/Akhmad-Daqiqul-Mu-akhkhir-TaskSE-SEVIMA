<?php

namespace App\Http\Controllers;

use App\Models\SubjectClass;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = SubjectClass::withCount(['students', 'meetings'])->get();

        return view('subjects.index', compact('subjects'));
    }

    public function show($id)
    {
        $subject = SubjectClass::findOrFail($id);

        $meetings = $subject->meetings()->orderBy('pertemuan_ke', 'asc')->get();

        $students = $subject->students()->with('attendances')->get();

        return view('subjects.show', compact('subject', 'meetings', 'students'));
    }
}
