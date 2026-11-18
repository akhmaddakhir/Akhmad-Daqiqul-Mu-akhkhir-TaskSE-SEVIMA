<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Meeting;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // Simpan atau update absensi mahasiswa pada suatu pertemuan
    public function store(Request $request, $meetingId)
    {
        $meeting = Meeting::findOrFail($meetingId);

        // Jika status dikirim, simpan per mahasiswa
        if ($request->has('status')) {
            foreach ($request->status as $studentId => $status) {
                if ($status) {
                    Attendance::updateOrCreate(
                        [
                            'meeting_id' => $meeting->id,
                            'student_id' => $studentId,
                        ],
                        [
                            'status' => $status,
                            'keterangan' => $request->keterangan[$studentId] ?? null,
                        ]
                    );
                }
            }
        }

        return redirect()
            ->route('subjects.show', $meeting->subject_id)
            ->with('success', 'Absensi Pertemuan ke-' . $meeting->pertemuan_ke . ' berhasil disimpan.');
    }

    // Tampilkan rekapitulasi kehadiran seluruh mahasiswa
    public function recap()
    {
        $students = Student::with(['subject.meetings', 'attendances'])->orderBy('nim')->get();

        $totalHadir = 0;
        $totalIzin = 0;
        $totalSakit = 0;
        $totalAlpa = 0;

        // Hitung rekap kehadiran per mahasiswa langsung di controller
        foreach ($students as $student) {
            $hadir = $student->attendances->where('status', 'hadir')->count();
            $izin = $student->attendances->where('status', 'izin')->count();
            $sakit = $student->attendances->where('status', 'sakit')->count();
            $alpa = $student->attendances->whereIn('status', ['alpa', 'alpha'])->count();

            // Total pertemuan kelas mahasiswa ini
            $totalPertemuan = $student->subject ? $student->subject->meetings->count() : 0;

            // Hitung persentase kehadiran: (Hadir / Total Pertemuan) * 100%
            $persentase = $totalPertemuan > 0 ? round(($hadir / $totalPertemuan) * 100) : 0;

            // Tempelkan nilai hasil hitung ke mahasiswa agar view tinggal menampilkan
            $student->hadir = $hadir;
            $student->izin = $izin;
            $student->sakit = $sakit;
            $student->alpa = $alpa;
            $student->persentase = $persentase;

            // Tambahkan ke total akumulasi
            $totalHadir += $hadir;
            $totalIzin += $izin;
            $totalSakit += $sakit;
            $totalAlpa += $alpa;
        }

        return view('attendances.recap', compact(
            'students',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpa'
        ));
    }
}
