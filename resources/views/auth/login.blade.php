@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<h2>Login</h2>

@if($errors->any())
    <div class="alert alert-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('login') }}" class="form-grid">
    @csrf
    <div>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
    </div>
    <div>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div class="checkbox-row">
        <input type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
        <label for="remember" style="margin:0;font-weight:400;">Remember me</label>
    </div>
    <button type="submit" class="btn">Login</button>
</form>

<p class="auth-footer">
    Don't have an account? <a href="{{ route('register') }}">Register</a>
</p>
@endsection
