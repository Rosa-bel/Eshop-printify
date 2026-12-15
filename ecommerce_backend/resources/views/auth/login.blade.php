@extends('auth.layout')
@section('title', 'Log in')
@section('content')
<h1>Welcome back</h1><p>Log in to view product details and manage your cart.</p>
<form method="POST" action="{{ route('login.store') }}">@csrf
    <label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>@error('email')<div class="error">{{ $message }}</div>@enderror
    <label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required>@error('password')<div class="error">{{ $message }}</div>@enderror
    <label style="display:flex;align-items:center;gap:8px;font-weight:400"><input style="width:auto" type="checkbox" name="remember" value="1"> Remember me</label>
    <button type="submit">Log in</button>
</form><div class="links"><a href="{{ route('password.request') }}">Forgot password?</a><a href="{{ route('register') }}">Create account</a></div>
@endsection
