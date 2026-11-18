<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Meeting;
use App\Models\Student;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $meetings = Meeting::all();

        foreach ($meetings as $meeting) {
            $students = Student::where('subject_id', $meeting->subject_id)->get();

            foreach ($students as $index => $student) {
                if ($meeting->pertemuan_ke === 1) {
                    $status = 'hadir';
                    $keterangan = null;
                } else {
                    if ($index === 1) {
                        $status = 'izin';
                        $keterangan = 'Izin acara keluarga';
                    } elseif ($index === 2) {
                        $status = 'sakit';
                        $keterangan = 'Surat keterangan dokter';
                    } else {
                        $status = 'hadir';
                        $keterangan = null;
                    }
                }

                Attendance::updateOrCreate(
                    [
                        'meeting_id' => $meeting->id,
                        'student_id' => $student->id,
                    ],
                    [
                        'status' => $status,
                        'keterangan' => $keterangan,
                    ]
                );
            }
        }
    }
}
