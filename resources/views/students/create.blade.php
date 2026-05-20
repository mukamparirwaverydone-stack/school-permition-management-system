@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
<div class="card">
    <h2>Register Student</h2>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin-left:1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('students.store') }}" class="form-grid">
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
            <a href="{{ route('reports.students') }}" class="btn btn-secondary">View Students Report</a>
        </div>
    </form>
</div>
@endsection
