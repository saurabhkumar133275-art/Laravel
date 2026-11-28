@extends('layouts.auth')

@section('title', 'Choose a new password')

@section('content')
    <div class="auth-heading">
        <p class="eyebrow">ACCOUNT RECOVERY</p>
        <h2>Choose a new password</h2>
        <p>Use a strong password you don’t use elsewhere.</p>
    </div>

    @if ($errors->any())
        <div class="auth-alert" role="alert">We couldn’t reset your password. Review the details below.</div>
    @endif

    <form class="auth-form" action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="auth-field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required autofocus aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
            @error('email')<p class="auth-field-error">{{ $message }}</p>@enderror
        </div>

        <div class="auth-field">
            <label for="password">New password</label>
            <div class="auth-password-wrap">
                <input id="password" name="password" type="password" autocomplete="new-password" required aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                <button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-pressed="false">Show</button>
            </div>
            @error('password')<p class="auth-field-error">{{ $message }}</p>@enderror
        </div>

        <div class="auth-field">
            <label for="password_confirmation">Confirm new password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
        </div>

        <button class="button button-primary auth-submit" type="submit">Save new password <span aria-hidden="true">→</span></button>
    </form>

    <p class="auth-switch"><a href="{{ route('login') }}">← Back to sign in</a></p>
@endsection
