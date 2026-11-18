<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\SubjectClass;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    // Tampilkan form tambah pertemuan baru
    public function create($subjectId)
    {
        $subject = SubjectClass::findOrFail($subjectId);
        $nextMeeting = ($subject->meetings()->max('pertemuan_ke') ?? 0) + 1;

        return view('meetings.create', compact('subject', 'nextMeeting'));
    }

    // Simpan pertemuan baru ke database
    public function store(Request $request, $subjectId)
    {
        $subject = SubjectClass::findOrFail($subjectId);

        // Validasi simple: jika field terisi maka simpan
        $request->validate([
            'pertemuan_ke' => 'required',
            'topik' => 'required',
            'tanggal' => 'required',
        ]);

        $meeting = Meeting::create([
            'subject_id' => $subject->id,
            'pertemuan_ke' => $request->pertemuan_ke,
            'topik' => $request->topik,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()
            ->route('meetings.show', $meeting->id)
            ->with('success', 'Pertemuan baru berhasil dibuat.');
    }

    // Tampilkan lembar input absensi pertemuan
    public function show($id)
    {
        $meeting = Meeting::findOrFail($id);
        $subject = $meeting->subject;
        $students = $subject->students;

        // Ambil data absensi pertemuan ini dalam bentuk key [student_id => attendance]
        $attendances = $meeting->attendances->keyBy('student_id');

        // Hitung total tiap status pada pertemuan ini
        $totalHadir = $meeting->attendances->where('status', 'hadir')->count();
        $totalIzin = $meeting->attendances->where('status', 'izin')->count();
        $totalSakit = $meeting->attendances->where('status', 'sakit')->count();
        $totalAlpa = $meeting->attendances->whereIn('status', ['alpa', 'alpha'])->count();

        // Tempelkan status dan keterangan ke masing-masing mahasiswa agar view bersih tanpa @php
        foreach ($students as $student) {
            $att = $attendances->get($student->id);
            $student->status = $att ? ($att->status === 'alpha' ? 'alpa' : $att->status) : '';
            $student->keterangan = $att ? $att->keterangan : '';
        }

        return view('meetings.show', compact(
            'meeting',
            'subject',
            'students',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpa'
        ));
    }
}
