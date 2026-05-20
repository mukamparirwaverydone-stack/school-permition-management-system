@extends('layouts.app')

@section('title', 'Add Staff Member')

@section('content')
<div class="card">
    <h2>Register Staff Member</h2>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin-left:1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('staff.store') }}" class="form-grid">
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
            <a href="{{ route('reports.staff') }}" class="btn btn-secondary">View Staff Report</a>
        </div>
    </form>
</div>
@endsection
