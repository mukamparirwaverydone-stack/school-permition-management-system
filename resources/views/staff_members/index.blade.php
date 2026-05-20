@extends('layouts.app')

@section('title', 'Staff Member')

@section('content')
<div class="card" style="margin-bottom:1.5rem;">
    <h2>Staff Member — Register</h2>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin-left:1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('staff_member.store') }}" class="form-grid">
        @csrf
        <div>
            <label for="staff_names">Staff Name(s)</label>
            <input type="text" id="staff_names" name="staff_names" value="{{ old('staff_names') }}" required>
        </div>
        <div>
            <label for="position">Position</label>
            <input type="text" id="position" name="position" value="{{ old('position') }}" required>
        </div>
        <div>
            <label for="telephone">Telephone</label>
            <input type="text" id="telephone" name="telephone" value="{{ old('telephone') }}" required>
        </div>
        <div class="actions">
            <button type="submit" class="btn">Save Staff Member</button>
        </div>
    </form>
</div>

<div class="card">
    <h2>Registered Staff</h2>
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
