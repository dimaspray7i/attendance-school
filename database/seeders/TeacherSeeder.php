<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            [
                'nip' => '198501152010011001',
                'name' => 'Drs. Bambang Sudarsono, M.Pd.',
                'gender' => 'L',
                'phone' => '081234560011',
                'email' => 'bambang.sudarsono@sekolah.id',
                'address' => 'Jl. Pendidikan No. 12, Jakarta',
                'status' => 'active',
            ],
            [
                'nip' => '198804202012022002',
                'name' => 'Siti Nurhaliza, S.Kom., M.T.',
                'gender' => 'P',
                'phone' => '081234560022',
                'email' => 'siti.nurhaliza@sekolah.id',
                'address' => 'Jl. Melati No. 45, Jakarta',
                'status' => 'active',
            ],
            [
                'nip' => '199003102015031003',
                'name' => 'Rizky Pratama, S.Pd.',
                'gender' => 'L',
                'phone' => '081234560033',
                'email' => 'rizky.pratama@sekolah.id',
                'address' => 'Jl. Kemang Raya No. 8, Jakarta',
                'status' => 'active',
            ],
            [
                'nip' => '199208152018042004',
                'name' => 'Dewi Lestari, S.Pd., M.Ed.',
                'gender' => 'P',
                'phone' => '081234560044',
                'email' => 'dewi.lestari@sekolah.id',
                'address' => 'Jl. Flamboyan No. 20, Jakarta',
                'status' => 'active',
            ],
        ];

        foreach ($teachers as $data) {
            $teacher = Teacher::firstOrCreate(
                ['nip' => $data['nip']],
                $data
            );
        }

        // Hubungkan guru sebagai wali kelas untuk beberapa kelas pertama
        $classes = SchoolClass::take(4)->get();
        $teacherList = Teacher::take(4)->get();

        foreach ($classes as $idx => $class) {
            if (isset($teacherList[$idx])) {
                $class->update(['teacher_id' => $teacherList[$idx]->id]);
            }
        }
    }
}
