@extends('layouts.auth')

@section('title', 'Reset password')

@section('content')
    <div class="auth-heading">
        <p class="eyebrow">ACCOUNT RECOVERY</p>
        <h2>Reset your password</h2>
        <p>Enter your account email and we’ll send a secure reset link if an account exists.</p>
    </div>

    @if (session('status'))
        <div class="auth-status" role="status">{{ session('status') }}</div>
    @endif

    <form class="auth-form" action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="auth-field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
            @error('email')<p class="auth-field-error">{{ $message }}</p>@enderror
        </div>
        <button class="button button-primary auth-submit" type="submit">Send reset link <span aria-hidden="true">→</span></button>
    </form>

    <p class="auth-switch"><a href="{{ route('login') }}">← Back to sign in</a></p>
@endsection
