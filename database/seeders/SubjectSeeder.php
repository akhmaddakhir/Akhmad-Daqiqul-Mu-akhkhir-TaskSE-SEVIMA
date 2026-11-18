<?php

namespace Database\Seeders;

use App\Models\SubjectClass;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            [
                'nama_mata_kuliah' => 'Pemrograman Web Lanjut',
                'nama_kelas' => 'Kelas A',
                'dosen' => 'Dr. Budi Santoso, M.Kom.',
            ],
            [
                'nama_mata_kuliah' => 'Basis Data Terdistribusi',
                'nama_kelas' => 'Kelas B',
                'dosen' => 'Siti Aminah, S.T., M.Cs.',
            ],
            [
                'nama_mata_kuliah' => 'Rekayasa Perangkat Lunak',
                'nama_kelas' => 'Kelas Pagi',
                'dosen' => 'Andi Wijaya, S.Kom., M.T.',
            ],
        ];

        foreach ($subjects as $subject) {
            SubjectClass::updateOrCreate(
                [
                    'nama_mata_kuliah' => $subject['nama_mata_kuliah'],
                    'nama_kelas' => $subject['nama_kelas'],
                ],
                $subject
            );
        }
    }
}
