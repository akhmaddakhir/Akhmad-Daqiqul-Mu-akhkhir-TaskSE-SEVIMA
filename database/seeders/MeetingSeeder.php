<?php

namespace Database\Seeders;

use App\Models\Meeting;
use Illuminate\Database\Seeder;

class MeetingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $meetings = [
            [
                'subject_id' => 1,
                'pertemuan_ke' => 1,
                'topik' => 'Kontrak Kuliah & Arsitektur MVC Laravel',
                'tanggal' => '2026-11-04',
            ],
            [
                'subject_id' => 1,
                'pertemuan_ke' => 2,
                'topik' => 'Eloquent ORM & Database Migration',
                'tanggal' => '2026-11-11',
            ],
            [
                'subject_id' => 1,
                'pertemuan_ke' => 3,
                'topik' => 'Validasi Form & Pengelolaan Relasi Data',
                'tanggal' => '2026-11-18',
            ],
            [
                'subject_id' => 2,
                'pertemuan_ke' => 1,
                'topik' => 'Konsep Replikasi & Fragmentasi Data',
                'tanggal' => '2026-11-05',
            ],
            [
                'subject_id' => 2,
                'pertemuan_ke' => 2,
                'topik' => 'Transaksi Terdistribusi & Concurrency Control',
                'tanggal' => '2026-11-12',
            ],
            [
                'subject_id' => 3,
                'pertemuan_ke' => 1,
                'topik' => 'Software Development Life Cycle (SDLC)',
                'tanggal' => '2026-11-06',
            ],
        ];

        foreach ($meetings as $meeting) {
            Meeting::updateOrCreate(
                [
                    'subject_id' => $meeting['subject_id'],
                    'pertemuan_ke' => $meeting['pertemuan_ke'],
                ],
                $meeting
            );
        }
    }
}
