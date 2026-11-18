<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Meeting;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function store(Request $request, $meetingId)
    {
        $meeting = Meeting::findOrFail($meetingId);

        $request->validate([
            'status' => 'required|array',
            'keterangan' => 'nullable|array',
        ]);

        // Loop setiap mahasiswa yang dikirim dari form absensi
        foreach ($request->input('status', []) as $studentId => $statusValue) {
            $keteranganValues = $request->input('keterangan', []);
            $keteranganValue = $keteranganValues[$studentId] ?? null;

            Attendance::updateOrCreate(
                [
                    'meeting_id' => $meeting->id,
                    'student_id' => $studentId,
                ],
                [
                    'status' => $statusValue,
                    'keterangan' => $keteranganValue,
                ]
            );
        }

        return redirect()
            ->route('subjects.show', $meeting->subject_id)
            ->with('success', 'Absensi Pertemuan ke-' . $meeting->pertemuan_ke . ' berhasil disimpan.');
    }
}
