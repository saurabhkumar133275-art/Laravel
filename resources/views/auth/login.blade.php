@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
    <div class="auth-heading">
        <p class="eyebrow">WELCOME BACK</p>
        <h2>Sign in to Sprintboard</h2>
        <p>Pick up where your team left off.</p>
    </div>

    @if (session('status'))
        <div class="auth-status" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="auth-alert" role="alert">We couldn’t sign you in. Check your details and try again.</div>
    @endif

    <form class="auth-form" action="{{ route('login.store') }}" method="POST">
        @csrf
        <div class="auth-field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
            @error('email')<p class="auth-field-error">{{ $message }}</p>@enderror
        </div>

        <div class="auth-field">
            <div class="auth-label-row">
                <label for="password">Password</label>
                <a href="{{ route('password.request') }}">Forgot password?</a>
            </div>
            <div class="auth-password-wrap">
                <input id="password" name="password" type="password" autocomplete="current-password" required aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                <button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-pressed="false">Show</button>
            </div>
            @error('password')<p class="auth-field-error">{{ $message }}</p>@enderror
        </div>

        <label class="remember-option">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
            <span>Remember me</span>
        </label>

        <button class="button button-primary auth-submit" type="submit">Sign in <span aria-hidden="true">→</span></button>
    </form>

    <p class="auth-switch">New to Sprintboard? <a href="{{ route('register') }}">Create an account</a></p>
@endsection
