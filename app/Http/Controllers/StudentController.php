<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return view('students.index', [
            'students' => Student::withCount('permissions')->orderBy('stu_lastName')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'stu_firstName' => 'required|string|max:255',
            'stu_lastName' => 'required|string|max:255',
            'trade' => 'required|string|max:255',
            'class_name' => 'required|string|max:255',
            'level' => 'required|string|max:255',
        ]);

        Student::create($validated);

        return redirect()->route('student')
            ->with('success', 'Student registered successfully.');
    }
}
