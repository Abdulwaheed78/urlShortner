@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <div class="text-center mb-4">
        <h1 class="h2">Forgot password</h1>
        <p class="text-secondary">We will send a reset link to your email.</p>
    </div>

    <div class="card card-md">
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <x-form-input name="email" label="Email address" type="email" />
                <div class="form-footer">
                    <button type="submit" class="btn btn-primary w-100">Send reset link</button>
                </div>
            </form>
        </div>
        <div class="card-footer text-center">
            <a href="{{ route('login') }}">Back to login</a>
        </div>
    </div>
@endsection
