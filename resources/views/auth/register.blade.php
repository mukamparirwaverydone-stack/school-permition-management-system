@extends('layouts.guest')

@section('title', 'Register')

@section('content')
<h2>Register</h2>

@if($errors->any())
    <div class="alert alert-error">
        <ul style="margin-left:1rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register') }}" class="form-grid">
    @csrf
    <div>
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
    </div>
    <div>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
    </div>
    <div>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div>
        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>
    </div>
    <button type="submit" class="btn">Create Account</button>
</form>

<p class="auth-footer">
    Already have an account? <a href="{{ route('login') }}">Login</a>
</p>
@endsection
