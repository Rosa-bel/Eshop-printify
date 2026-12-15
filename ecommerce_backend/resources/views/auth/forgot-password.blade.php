@extends('auth.layout')
@section('title', 'Reset password')
@section('content')
<h1>Reset your password</h1><p>Enter your account email and we’ll send you a password reset link.</p>
<form method="POST" action="{{ route('password.email') }}">@csrf
    <label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>@error('email')<div class="error">{{ $message }}</div>@enderror
    <button type="submit">Email me a reset link</button>
</form><div class="links"><a href="{{ route('login') }}">Back to log in</a></div>
@endsection
