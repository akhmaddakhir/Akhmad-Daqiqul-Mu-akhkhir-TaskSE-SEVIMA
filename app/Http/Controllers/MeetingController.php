<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\SubjectClass;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    public function store(Request $request, $subjectId)
    {
        $subject = SubjectClass::findOrFail($subjectId);

        // Validasi input form pertemuan baru
        $request->validate([
            'pertemuan_ke' => 'required|integer|min:1',
            'topik' => 'required|string|max:255',
            'tanggal' => 'required|date',
        ]);

        // Simpan pertemuan baru ke database
        $meeting = Meeting::create([
            'subject_id' => $subject->id,
            'pertemuan_ke' => $request->input('pertemuan_ke'),
            'topik' => $request->input('topik'),
            'tanggal' => $request->input('tanggal'),
        ]);

        return redirect()
            ->route('meetings.show', $meeting->id)
            ->with('success', 'Pertemuan baru berhasil dibuat.');
    }

    public function show($id)
    {
        $meeting = Meeting::findOrFail($id);
        $subject = $meeting->subject;
        $students = $subject->students;

        // Susun absensi yang sudah ada ke dalam array [student_id => data_absensi]
        $existingAttendances = [];
        foreach ($meeting->attendances as $attendance) {
            $existingAttendances[$attendance->student_id] = $attendance;
        }

        return view('meetings.show', compact('meeting', 'subject', 'students', 'existingAttendances'));
    }
}
