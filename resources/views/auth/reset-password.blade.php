@extends('layouts.app')

@section('title', 'Reset Password - SneakPeak')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <h2 class="text-center fw-bold mb-4">Reset Password</h2>
                    <p class="text-center text-muted mb-4">Enter your new password</p>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <input type="hidden" name="email" value="{{ $email }}">

                        <div class="form-outline mb-4">
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autofocus>
                            <label class="form-label" for="password">New Password</label>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-outline mb-4">
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                            <label class="form-label" for="password_confirmation">Confirm Password</label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">Reset Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
