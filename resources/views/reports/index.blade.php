@extends('layouts.app')

@section('title', 'Report')

@section('content')
<div class="card report-section">
    <h2>Students Report</h2>
    @if($students->isEmpty())
        <p style="color:#64748b;">No students registered.</p>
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

<div class="card report-section">
    <h2>Staff Members Report</h2>
    @if($staffMembers->isEmpty())
        <p style="color:#64748b;">No staff members registered.</p>
    @else
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Position</th>
                <th>Telephone</th>
                <th>Approvals</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staffMembers as $staff)
            <tr>
                <td>{{ $staff->staff_member_id }}</td>
                <td>{{ $staff->staff_names }}</td>
                <td>{{ $staff->position }}</td>
                <td>{{ $staff->telephone }}</td>
                <td><span class="badge">{{ $staff->approved_permissions_count }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

<div class="card report-section">
    <h2>Permissions Report</h2>
    @if($permissions->isEmpty())
        <p style="color:#64748b;">No permissions recorded.</p>
    @else
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Permission</th>
                <th>Description</th>
                <th>Date</th>
                <th>Time</th>
                <th>Student</th>
                <th>Approved By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($permissions as $permission)
            <tr>
                <td>{{ $permission->permission_id }}</td>
                <td>{{ $permission->permission_name }}</td>
                <td>{{ Str::limit($permission->description, 40) }}</td>
                <td>{{ $permission->permission_date->format('Y-m-d') }}</td>
                <td>{{ substr($permission->time, 0, 5) }}</td>
                <td>{{ $permission->student->stu_firstName }} {{ $permission->student->stu_lastName }}</td>
                <td>{{ $permission->staffMember->staff_names }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

<div class="card report-section">
    <h2>Student Information Report</h2>
    @if($studentProfiles->isEmpty())
        <p style="color:#64748b;">No student information available.</p>
    @else
        @foreach($studentProfiles as $student)
        <div class="profile-block">
            <h3>
                {{ $student->stu_firstName }} {{ $student->stu_lastName }}
                <span class="badge">ID: {{ $student->student_id }}</span>
            </h3>
            <p class="profile-meta">
                <strong>Trade:</strong> {{ $student->trade }} |
                <strong>Class:</strong> {{ $student->class_name }} |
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
                        <td>{{ $permission->staffMember->staff_names }}</td>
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
