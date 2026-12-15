@extends('auth.layout')
@section('title', 'Create account')
@section('content')
<h1>Create account</h1><p>Sign up to see product details and add products to your cart.</p>
<form method="POST" action="{{ route('register.store') }}">@csrf
    <label for="name">Name</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>@error('name')<div class="error">{{ $message }}</div>@enderror
    <label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<div class="error">{{ $message }}</div>@enderror
    <label for="password">Password</label><input id="password" name="password" type="password" autocomplete="new-password" required>@error('password')<div class="error">{{ $message }}</div>@enderror
    <label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
    <button type="submit">Create account</button>
</form><div class="links"><a href="{{ route('login') }}">Already registered? Log in</a></div>
@endsection
