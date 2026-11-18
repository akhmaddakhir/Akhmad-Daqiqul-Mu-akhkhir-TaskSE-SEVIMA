<?php

namespace App\Http\Controllers;

use App\Models\SubjectClass;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // 1. Tampilkan daftar semua kelas di dashboard
    public function index()
    {
        $subjects = SubjectClass::withCount(['students', 'meetings'])->get();

        return view('subjects.index', compact('subjects'));
    }

    // 2. Tampilkan form untuk menambah kelas baru
    public function create()
    {
        return view('subjects.create');
    }

    // 3. Simpan data kelas baru ke database
    public function store(Request $request)
    {
        // Validasi sederhana: pastikan semua kolom terisi
        $request->validate([
            'nama_mata_kuliah' => 'required',
            'nama_kelas' => 'required',
            'dosen' => 'required',
        ]);

        SubjectClass::create([
            'nama_mata_kuliah' => $request->nama_mata_kuliah,
            'nama_kelas' => $request->nama_kelas,
            'dosen' => $request->dosen,
        ]);

        return redirect('/')
            ->with('success', 'Mata kuliah baru berhasil ditambahkan.');
    }

    // 4. Tampilkan halaman detail / kelola kelas
    public function show($id)
    {
        $subject = SubjectClass::findOrFail($id);
        $meetings = $subject->meetings()->orderBy('pertemuan_ke', 'asc')->get();
        $students = $subject->students()->with('attendances')->get();

        return view('subjects.show', compact('subject', 'meetings', 'students'));
    }

    // 5. Tampilkan form untuk mengedit kelas
    public function edit($id)
    {
        $subject = SubjectClass::findOrFail($id);

        return view('subjects.edit', compact('subject'));
    }

    // 6. Simpan perubahan data kelas
    public function update(Request $request, $id)
    {
        // Validasi sederhana
        $request->validate([
            'nama_mata_kuliah' => 'required',
            'nama_kelas' => 'required',
            'dosen' => 'required',
        ]);

        $subject = SubjectClass::findOrFail($id);
        $subject->update([
            'nama_mata_kuliah' => $request->nama_mata_kuliah,
            'nama_kelas' => $request->nama_kelas,
            'dosen' => $request->dosen,
        ]);

        return redirect('/')
            ->with('success', 'Data mata kuliah berhasil diubah.');
    }

    // 7. Hapus kelas dari database
    public function destroy($id)
    {
        $subject = SubjectClass::findOrFail($id);
        $subject->delete();

        return redirect('/')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
