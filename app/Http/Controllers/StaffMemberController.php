<?php

namespace App\Http\Controllers;

use App\Models\StaffMember;
use Illuminate\Http\Request;

class StaffMemberController extends Controller
{
    public function index()
    {
        return view('staff_members.index', [
            'staffMembers' => StaffMember::withCount('approvedPermissions')->orderBy('staff_names')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_names' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'telephone' => 'required|string|max:50',
        ]);

        StaffMember::create($validated);

        return redirect()->route('staff_member')
            ->with('success', 'Staff member registered successfully.');
    }
}
