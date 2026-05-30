<!-- =====================================================================
    resources/views/auth/login.blade.php
===================================================================== -->
@extends('layouts.app')
@section('title', 'Sign In — SwiftShip')
-- same styles as register --
@section('content')
<div class="auth-page">
    <div class="container">
        <div class="auth-card">
            <div class="text-center mb-4">
                <div style="font-size:2rem;margin-bottom:0.75rem">
                    <i class="bi bi-lightning-charge-fill" style="color:var(--electric)"></i>
                </div>
                <h1 style="font-size:1.5rem;margin-bottom:0.35rem">Welcome Back</h1>
                <p style="color:var(--text-muted);font-size:0.85rem">
                    New here?
                    <a href="{{ route('register') }}" style="color:var(--electric);font-weight:600">Create an account</a>
                </p>
            </div>
 
            @if($errors->any())
                <div class="alert-dark-error p-3 mb-4 rounded-2" style="font-size:0.85rem">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif
 
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label-dark" for="email">Email Address</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="form-control form-control-dark" placeholder="you@example.com" required autofocus>
                    </div>
                </div>
                <div class="mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label-dark mb-0" for="password">Password</label>
                        <a href="#" style="font-size:0.78rem;color:var(--electric)">Forgot password?</a>
                    </div>
                    <div class="input-icon-wrap">
                        <i class="bi bi-lock"></i>
                        <input type="password" id="password" name="password"
                            class="form-control form-control-dark" placeholder="Your password" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.82rem;color:var(--text-muted);cursor:pointer">
                        <input type="checkbox" name="remember" style="accent-color:var(--electric)">
                        Keep me signed in
                    </label>
                </div>
                <button type="submit" class="btn btn-electric w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>
            </form>
 
            <div class="mt-4 p-3 rounded-2" style="background:rgba(0,194,255,0.05);border:1px solid rgba(0,194,255,0.1);font-size:0.78rem;color:var(--text-muted);text-align:center">
                <strong style="color:var(--electric)">Demo credentials:</strong><br>
                Admin: admin@swiftship.com / password<br>
                Customer: customer@example.com / password
            </div>
        </div>
    </div>
</div>
@endsection