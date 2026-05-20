<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\StaffMember;
use App\Models\Student;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index', [
            'students' => Student::withCount('permissions')->orderBy('stu_lastName')->get(),
            'staffMembers' => StaffMember::withCount('approvedPermissions')->orderBy('staff_names')->get(),
            'permissions' => Permission::with(['student', 'staffMember'])
                ->orderByDesc('permission_date')
                ->orderByDesc('time')
                ->get(),
            'studentProfiles' => Student::with(['permissions.staffMember'])
                ->orderBy('stu_lastName')
                ->get(),
        ]);
    }
}
