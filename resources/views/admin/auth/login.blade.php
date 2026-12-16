@extends('layouts.app')

@section('title', 'Admin Login - Class 10 Marksheet')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white text-center py-3">
                <h5 class="mb-0"><i class="bi bi-shield-lock me-2 text-warning"></i>Admin Panel Login</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', 'admin@school.test') }}"
                               class="form-control @error('email') is-invalid @enderror" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Sign In to Admin Panel
                    </button>
                </form>
            </div>
            <div class="card-footer bg-light text-muted small">
                <div><strong>Test Admin Email:</strong> <code>admin@school.test</code></div>
                <div><strong>Test Password:</strong> <code>Admin@123</code></div>
            </div>
        </div>
    </div>
</div>
@endsection
