<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\StaffMember;
use App\Models\Student;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        return view('permissions.index', [
            'students' => Student::orderBy('stu_lastName')->get(),
            'staffMembers' => StaffMember::orderBy('staff_names')->get(),
            'permissions' => Permission::with(['student', 'staffMember'])
                ->orderByDesc('permission_date')
                ->orderByDesc('time')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'permission_name' => 'required|string|max:255',
            'description' => 'required|string',
            'time' => 'required|date_format:H:i',
            'permission_date' => 'required|date',
            'student_id' => 'required|exists:students,student_id',
            'staff_member_id' => 'required|exists:staff_members,staff_member_id',
        ]);

        Permission::create($validated);

        return redirect()->route('permission')
            ->with('success', 'Permission recorded and linked to student and approver.');
    }
}
