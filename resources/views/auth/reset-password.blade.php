@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <div class="text-center mb-4">
        <h1 class="h2">Reset password</h1>
        <p class="text-secondary">Choose a new secure password.</p>
    </div>

    <div class="card card-md">
        <div class="card-body">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <x-form-input name="email" label="Email address" type="email" :value="$email" />
                <x-form-input name="password" label="New password" type="password" />
                <x-form-input name="password_confirmation" label="Confirm password" type="password" />
                <div class="form-footer">
                    <button type="submit" class="btn btn-primary w-100">Reset password</button>
                </div>
            </form>
        </div>
        <div class="card-footer text-center">
            <a href="{{ route('login') }}">Back to login</a>
        </div>
    </div>
@endsection
