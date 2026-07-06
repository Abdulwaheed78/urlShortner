@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <div class="text-center mb-4">
        <h1 class="h2">Create account</h1>
        <p class="text-secondary">Start managing short links in minutes.</p>
    </div>

    <div class="card card-md">
        <div class="card-body">
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <x-form-input name="name" label="Name" />
                <x-form-input name="email" label="Email address" type="email" />
                <x-form-input name="password" label="Password" type="password" />
                <x-form-input name="password_confirmation" label="Confirm password" type="password" />
                <div class="form-footer">
                    <button type="submit" class="btn btn-primary w-100">Create account</button>
                </div>
            </form>
        </div>
        <div class="card-footer text-center">
            <a href="{{ route('login') }}">Already have an account?</a>
        </div>
    </div>
@endsection
