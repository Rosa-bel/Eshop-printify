@extends('auth.layout')
@section('title', 'Choose a new password')
@section('content')
<h1>Choose a new password</h1><p>Set a new password for your account.</p>
<form method="POST" action="{{ route('password.update') }}">@csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required>@error('email')<div class="error">{{ $message }}</div>@enderror
    <label for="password">New password</label><input id="password" name="password" type="password" autocomplete="new-password" required>@error('password')<div class="error">{{ $message }}</div>@enderror
    <label for="password_confirmation">Confirm new password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
    <button type="submit">Save new password</button>
</form>
@endsection
