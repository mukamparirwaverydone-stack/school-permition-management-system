@extends('layouts.app')

@section('title', 'Student Information')

@section('content')
<div class="card">
    <h2>Student Information Report</h2>
    <p style="color:#64748b;font-size:.9rem;margin-bottom:1.25rem;">
        Complete student profiles with linked permission and approval details.
    </p>

    @if($students->isEmpty())
        <p style="color:#64748b;">No student information available.</p>
    @else
        @foreach($students as $student)
        <div style="border:1px solid #e2e8f0;border-radius:8px;padding:1.25rem;margin-bottom:1.25rem;">
            <h3 style="color:#1e3a8a;margin-bottom:.5rem;">
                {{ $student->stu_firstName }} {{ $student->stu_lastName }}
                <span class="badge">ID: {{ $student->student_id }}</span>
            </h3>
            <p style="font-size:.9rem;margin-bottom:.75rem;">
                <strong>Trade:</strong> {{ $student->trade }} &nbsp;|&nbsp;
                <strong>Class:</strong> {{ $student->class_name }} &nbsp;|&nbsp;
                <strong>Level:</strong> {{ $student->level }}
            </p>

            @if($student->permissions->isEmpty())
                <p style="color:#64748b;font-size:.85rem;">No permissions on record.</p>
            @else
            <table>
                <thead>
                    <tr>
                        <th>Permission</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Approved By</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($student->permissions as $permission)
                    <tr>
                        <td>{{ $permission->permission_name }}</td>
                        <td>{{ $permission->description }}</td>
                        <td>{{ $permission->permission_date->format('Y-m-d') }}</td>
                        <td>{{ substr($permission->time, 0, 5) }}</td>
                        <td>{{ $permission->staffMember->staff_names }} ({{ $permission->staffMember->position }})</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
        @endforeach
    @endif
</div>
@endsection
