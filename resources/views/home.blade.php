@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="stats">
    <div class="stat-card">
        <div class="num">{{ $studentCount }}</div>
        <div class="lbl">Students</div>
    </div>
    <div class="stat-card">
        <div class="num">{{ $staffCount }}</div>
        <div class="lbl">Staff Members</div>
    </div>
    <div class="stat-card">
        <div class="num">{{ $permissionCount }}</div>
        <div class="lbl">Permissions</div>
    </div>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <div class="menu-grid">
        <a class="menu-item" href="{{ route('students.create') }}">
            Register Student
            <small>Insert student record (name, trade, class, level)</small>
        </a>
        <a class="menu-item" href="{{ route('staff.create') }}">
            Register Staff Member
            <small>Insert staff record (name, position, telephone)</small>
        </a>
        <a class="menu-item" href="{{ route('permissions.create') }}">
            Record Permission
            <small>Link permission to requesting student and approving staff</small>
        </a>
        <a class="menu-item" href="{{ route('reports.student_information') }}">
            Student Information Report
            <small>Full student profile with permission history</small>
        </a>
    </div>
</div>
@endsection
