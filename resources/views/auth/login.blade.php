@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="text-center mb-4">
        <h1 class="h2">Sign in</h1>
        <p class="text-secondary">Use your account to access the dashboard.</p>
    </div>

    <div class="card card-md">
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <x-form-input name="email" label="Email address" type="email" />
                <x-form-input name="password" label="Password" type="password" />
                <x-form-check name="remember" label="Remember me" />
                <div class="form-footer">
                    <button type="submit" class="btn btn-primary w-100">Sign in</button>
                </div>
            </form>
        </div>
        <div class="card-footer text-center">
            <a href="{{ route('password.request') }}">Forgot password?</a>
            <span class="mx-2">·</span>
            <a href="{{ route('register') }}">Create account</a>
        </div>
    </div>
@endsection
