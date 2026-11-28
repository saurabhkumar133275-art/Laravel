@extends('layouts.auth')

@section('title', 'Create account')

@section('content')
    <div class="auth-heading">
        <p class="eyebrow">GET STARTED</p>
        <h2>Create your account</h2>
        <p>Bring your team’s sprint planning into focus.</p>
    </div>

    <form class="auth-form" action="{{ route('register.store') }}" method="POST">
        @csrf
        <div class="auth-field">
            <label for="name">Full name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}">
            @error('name')<p class="auth-field-error">{{ $message }}</p>@enderror
        </div>

        <div class="auth-field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
            @error('email')<p class="auth-field-error">{{ $message }}</p>@enderror
        </div>

        <div class="auth-field">
            <label for="password">Password</label>
            <div class="auth-password-wrap">
                <input id="password" name="password" type="password" autocomplete="new-password" required aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                <button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-pressed="false">Show</button>
            </div>
            @error('password')<p class="auth-field-error">{{ $message }}</p>@enderror
        </div>

        <div class="auth-field">
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
        </div>

        <button class="button button-primary auth-submit" type="submit">Create account <span aria-hidden="true">→</span></button>
    </form>

    <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
