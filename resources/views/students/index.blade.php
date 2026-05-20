@extends('layouts.app')

@section('title', 'Student')

@section('content')
<div class="card" style="margin-bottom:1.5rem;">
    <h2>Student — Register</h2>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin-left:1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('student.store') }}" class="form-grid">
        @csrf
        <div>
            <label for="stu_firstName">First Name</label>
            <input type="text" id="stu_firstName" name="stu_firstName" value="{{ old('stu_firstName') }}" required>
        </div>
        <div>
            <label for="stu_lastName">Last Name</label>
            <input type="text" id="stu_lastName" name="stu_lastName" value="{{ old('stu_lastName') }}" required>
        </div>
        <div>
            <label for="trade">Trade</label>
            <input type="text" id="trade" name="trade" value="{{ old('trade') }}" required>
        </div>
        <div>
            <label for="class_name">Class Name</label>
            <input type="text" id="class_name" name="class_name" value="{{ old('class_name') }}" required>
        </div>
        <div>
            <label for="level">Level</label>
            <input type="text" id="level" name="level" value="{{ old('level') }}" required>
        </div>
        <div class="actions">
            <button type="submit" class="btn">Save Student</button>
        </div>
    </form>
</div>

<div class="card">
    <h2>Registered Students</h2>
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
