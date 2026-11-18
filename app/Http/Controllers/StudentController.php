<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SubjectClass;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Tampilkan form tambah mahasiswa ke kelas
    public function create($subjectId)
    {
        $subject = SubjectClass::findOrFail($subjectId);

        return view('students.create', compact('subject'));
    }

    // Simpan mahasiswa baru ke database
    public function store(Request $request, $subjectId)
    {
        $subject = SubjectClass::findOrFail($subjectId);

        // Validasi simple
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
        ]);

        Student::create([
            'subject_id' => $subject->id,
            'nim' => $request->nim,
            'nama' => $request->nama,
        ]);

        return redirect()
            ->route('subjects.show', $subject->id)
            ->with('success', 'Mahasiswa berhasil didaftarkan ke kelas.');
    }
}
