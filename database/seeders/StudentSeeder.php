<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            // Mahasiswa Subject 1 (Pemrograman Web Lanjut)
            ['subject_id' => 1, 'nim' => '202410370311001', 'nama' => 'Ahmad Fauzi'],
            ['subject_id' => 1, 'nim' => '202410370311002', 'nama' => 'Nabila Putri'],
            ['subject_id' => 1, 'nim' => '202410370311003', 'nama' => 'Rizky Pratama'],
            ['subject_id' => 1, 'nim' => '202410370311004', 'nama' => 'Dina Marlina'],

            // Mahasiswa Subject 2 (Basis Data Terdistribusi)
            ['subject_id' => 2, 'nim' => '202410370311005', 'nama' => 'Bagas Saputra'],
            ['subject_id' => 2, 'nim' => '202410370311006', 'nama' => 'Citra Lestari'],
            ['subject_id' => 2, 'nim' => '202410370311007', 'nama' => 'Fajar Nugroho'],

            // Mahasiswa Subject 3 (Rekayasa Perangkat Lunak)
            ['subject_id' => 3, 'nim' => '202410370311008', 'nama' => 'Salsaabila Azzahra'],
            ['subject_id' => 3, 'nim' => '202410370311009', 'nama' => 'Dimas Aditya'],
            ['subject_id' => 3, 'nim' => '202410370311010', 'nama' => 'Putri Maharani'],
        ];

        foreach ($students as $student) {
            Student::updateOrCreate(
                ['nim' => $student['nim'], 'subject_id' => $student['subject_id']],
                $student
            );
        }
    }
}
