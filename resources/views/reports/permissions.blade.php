@extends('layouts.app')

@section('title', 'Permissions Report')

@section('content')
<div class="card">
    <h2>Permissions Report</h2>
    <div class="actions" style="margin-bottom:1rem;">
        <a href="{{ route('permissions.create') }}" class="btn">Record Permission</a>
    </div>
    @if($permissions->isEmpty())
        <p style="color:#64748b;">No permissions recorded yet.</p>
    @else
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Permission</th>
                <th>Description</th>
                <th>Date</th>
                <th>Time</th>
                <th>Student (Requester)</th>
                <th>Staff (Approver)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($permissions as $permission)
            <tr>
                <td>{{ $permission->permission_id }}</td>
                <td>{{ $permission->permission_name }}</td>
                <td>{{ Str::limit($permission->description, 50) }}</td>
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
