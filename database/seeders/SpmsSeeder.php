<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\StaffMember;
use App\Models\Student;
use Illuminate\Database\Seeder;

class SpmsSeeder extends Seeder
{
    public function run(): void
    {
        $student = Student::create([
            'stu_firstName' => 'Jean',
            'stu_lastName' => 'Mukamana',
            'trade' => 'Electrical',
            'class_name' => 'S4A',
            'level' => 'Level 4',
        ]);

        $staff = StaffMember::create([
            'staff_names' => 'Alice Uwimana',
            'position' => 'Discipline Officer',
            'telephone' => '0788000001',
        ]);

        Permission::create([
            'permission_name' => 'Leave Campus',
            'description' => 'Medical appointment off campus',
            'time' => '09:30',
            'permission_date' => now()->toDateString(),
            'student_id' => $student->student_id,
            'staff_member_id' => $staff->staff_member_id,
        ]);
    }
}
