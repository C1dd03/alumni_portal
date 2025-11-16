@extends('layouts.app')

@section('title', 'Alumni Login')

@section('content')
<div class="card shadow-lg p-5 mx-auto" style="max-width: 400px;">
    <h3 class="text-center mb-4">Alumni Login</h3>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    {{-- Error Messages --}}
    @if (session('error'))
        <div class="alert alert-danger text-center">{{ session('error') }}</div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger text-center">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('alumni.login.submit') }}" method="POST">
        @csrf

        <div class="mb-3 input-field">
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder=" " required>
            <label>Email</label>
        </div>

        <div class="mb-3 input-field">
            <input type="password" name="password" class="form-control" placeholder=" " required>
            <label>Password</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-3">Login</button>
    </form>

    <p class="text-center mt-3 mb-0">
        Don't have an account? <a href="{{ route('alumni.register') }}">Register here</a>
    </p>
</div>
@endsection
