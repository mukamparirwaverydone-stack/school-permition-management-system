@extends('layouts.app')

@section('title', 'Permission')

@section('content')
<div class="card" style="margin-bottom:1.5rem;">
    <h2>Permission — Record</h2>
    <p style="color:#64748b;font-size:.9rem;margin-bottom:1rem;">
        Each permission is linked to the <strong>student who requested it</strong> and the <strong>staff member who approved it</strong>.
    </p>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin-left:1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($students->isEmpty() || $staffMembers->isEmpty())
        <div class="alert alert-error">
            @if($students->isEmpty())
                No students found. Add records on the <a href="{{ route('student') }}">Student</a> page first.
            @endif
            @if($staffMembers->isEmpty())
                No staff members found. Add records on the <a href="{{ route('staff_member') }}">Staff Member</a> page first.
            @endif
        </div>
    @else
    <form method="POST" action="{{ route('permission.store') }}" class="form-grid">
        @csrf
        <div>
            <label for="permission_name">Permission Name</label>
            <input type="text" id="permission_name" name="permission_name" value="{{ old('permission_name') }}" required>
        </div>
        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description" required>{{ old('description') }}</textarea>
        </div>
        <div>
            <label for="time">Time</label>
            <input type="time" id="time" name="time" value="{{ old('time') }}" required>
        </div>
        <div>
            <label for="permission_date">Date</label>
            <input type="date" id="permission_date" name="permission_date" value="{{ old('permission_date', date('Y-m-d')) }}" required>
        </div>
        <div>
            <label for="student_id">Student (Requester)</label>
            <select id="student_id" name="student_id" required>
                <option value="">— Select student —</option>
                @foreach($students as $student)
                    <option value="{{ $student->student_id }}" @selected(old('student_id') == $student->student_id)>
                        {{ $student->stu_firstName }} {{ $student->stu_lastName }} — {{ $student->class_name }} ({{ $student->trade }})
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="staff_member_id">Staff Member (Approver)</label>
            <select id="staff_member_id" name="staff_member_id" required>
                <option value="">— Select staff —</option>
                @foreach($staffMembers as $staff)
                    <option value="{{ $staff->staff_member_id }}" @selected(old('staff_member_id') == $staff->staff_member_id)>
                        {{ $staff->staff_names }} — {{ $staff->position }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="actions">
            <button type="submit" class="btn">Save Permission</button>
        </div>
    </form>
    @endif
</div>

<div class="card">
    <h2>Recorded Permissions</h2>
    @if($permissions->isEmpty())
        <p style="color:#64748b;">No permissions recorded yet.</p>
    @else
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Permission</th>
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
@endsection
