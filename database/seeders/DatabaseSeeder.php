<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@sihadir.sch.id'],
            ['name' => 'Administrator SiHadir', 'role' => 'admin', 'password' => 'password123']
        );
        $teacher = User::updateOrCreate(
            ['email' => 'zaki.guru@sihadir.sch.id'],
            ['name' => 'Ahmad Zaki', 'role' => 'guru', 'password' => 'password123']
        );

        $classes = [
            ['name' => 'X TJKT 1', 'grade' => 'X', 'school_year' => '2026/2027', 'homeroom_teacher_id' => $teacher->id],
            ['name' => 'X TJKT 2', 'grade' => 'X', 'school_year' => '2026/2027', 'homeroom_teacher_id' => $teacher->id],
            ['name' => 'XI RPL 1', 'grade' => 'XI', 'school_year' => '2026/2027', 'homeroom_teacher_id' => null],
            ['name' => 'XII RPL 1', 'grade' => 'XII', 'school_year' => '2026/2027', 'homeroom_teacher_id' => null],
        ];
        foreach ($classes as $class) {
            Classroom::updateOrCreate(['name' => $class['name']], $class);
        }

        foreach ([
            ['code' => 'PWB-01', 'name' => 'Pemrograman Web & Perangkat Bergerak', 'weekly_hours' => 4],
            ['code' => 'BSD-02', 'name' => 'Basis Data', 'weekly_hours' => 4],
            ['code' => 'ASJ-03', 'name' => 'Administrasi Sistem Jaringan', 'weekly_hours' => 6],
            ['code' => 'PBO-04', 'name' => 'Pemrograman Berorientasi Objek', 'weekly_hours' => 4],
        ] as $subject) {
            Subject::updateOrCreate(['code' => $subject['code']], $subject);
        }

        $students = [
            ['2524101', 'Aulia Rahma', 'P', 'X TJKT 1'],
            ['2524102', 'Bima Sakti Putra', 'L', 'X TJKT 1'],
            ['2524103', 'Citra Lestari', 'P', 'X TJKT 1'],
            ['2524104', 'Dimas Pratama', 'L', 'X TJKT 1'],
            ['2524105', 'Eka Putriani', 'P', 'X TJKT 1'],
            ['2524106', 'Fajar Ramadhan', 'L', 'X TJKT 1'],
            ['2524201', 'Gita Savitri', 'P', 'X TJKT 2'],
            ['2524301', 'Hendra Wijaya', 'L', 'XI RPL 1'],
        ];
        foreach ($students as [$nis, $name, $gender, $className]) {
            Student::updateOrCreate(
                ['nis' => $nis],
                [
                    'name' => $name,
                    'gender' => $gender,
                    'classroom_id' => Classroom::where('name', $className)->value('id'),
                    'guardian_phone' => null,
                    'qr_token' => 'SHD-'.$nis,
                ]
            );
        }

        $this->command?->info('Akun demo: admin@sihadir.sch.id dan zaki.guru@sihadir.sch.id (kata sandi password123).');
    }
}
