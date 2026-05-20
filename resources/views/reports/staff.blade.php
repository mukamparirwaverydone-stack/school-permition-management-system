@extends('layouts.app')

@section('title', 'Staff Report')

@section('content')
<div class="card">
    <h2>Staff Members Report</h2>
    <div class="actions" style="margin-bottom:1rem;">
        <a href="{{ route('staff.create') }}" class="btn">Add Staff Member</a>
    </div>
    @if($staffMembers->isEmpty())
        <p style="color:#64748b;">No staff members registered yet.</p>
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
@endsection
