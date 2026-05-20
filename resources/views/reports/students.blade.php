@extends('layouts.app')

@section('title', 'Students Report')

@section('content')
<div class="card">
    <h2>Students Report</h2>
    <div class="actions" style="margin-bottom:1rem;">
        <a href="{{ route('students.create') }}" class="btn">Add Student</a>
    </div>
    @if($students->isEmpty())
        <p style="color:#64748b;">No students registered yet.</p>
    @else
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Trade</th>
                <th>Class</th>
                <th>Level</th>
                <th>Permissions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td>{{ $student->student_id }}</td>
                <td>{{ $student->stu_firstName }}</td>
                <td>{{ $student->stu_lastName }}</td>
                <td>{{ $student->trade }}</td>
                <td>{{ $student->class_name }}</td>
                <td>{{ $student->level }}</td>
                <td><span class="badge">{{ $student->permissions_count }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
