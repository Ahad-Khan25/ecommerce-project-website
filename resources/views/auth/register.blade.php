<!-- =====================================================================
 resources/views/auth/register.blade.php
===================================================================== -->
@extends('layouts.app')
@section('title', 'Create Account — SwiftShip')
 
@push('styles')
<style>
    .auth-page {
        min-height: calc(100vh - 62px);
        background: var(--navy);
        display: flex;
        align-items: center;
        padding: 3rem 0;
        position: relative;
        overflow: hidden;
    }
    .auth-page::before {
        content: '';
        position: absolute;
        top: -200px; right: -200px;
        width: 600px; height: 600px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(0,194,255,0.05) 0%, transparent 65%);
        pointer-events: none;
    }
    .auth-card {
        background: var(--navy-card);
        border: 1px solid var(--navy-border);
        border-radius: 16px;
        padding: 2.5rem;
        width: 100%;
        max-width: 480px;
        margin: 0 auto;
        position: relative;
    }
    .auth-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--electric), rgba(0,194,255,0));
        border-radius: 16px 16px 0 0;
    }
    .input-icon-wrap {
        position: relative;
    }
    .input-icon-wrap .bi {
        position: absolute;
        left: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-faint);
        font-size: 0.95rem;
        pointer-events: none;
    }
    .input-icon-wrap .form-control-dark {
        padding-left: 2.5rem;
    }
    .divider-or {
        display: flex;
        align-items: center;
        gap: 1rem;
        color: var(--text-faint);
        font-size: 0.78rem;
    }
    .divider-or::before,
    .divider-or::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--navy-border);
    }
    .strength-bar {
        height: 3px;
        border-radius: 2px;
        background: var(--navy-border);
        overflow: hidden;
        margin-top: 6px;
    }
    .strength-fill {
        height: 100%;
        width: 0%;
        border-radius: 2px;
        transition: width 0.3s, background 0.3s;
    }
</style>
@endpush
 
@section('content')
<div class="auth-page">
    <div class="container">
        <div class="auth-card">
            {{-- Header --}}
            <div class="text-center mb-4">
                <div style="font-size:2rem;margin-bottom:0.75rem">
                    <i class="bi bi-person-plus" style="color:var(--electric)"></i>
                </div>
                <h1 style="font-size:1.5rem;margin-bottom:0.35rem">Create Your Account</h1>
                <p style="color:var(--text-muted);font-size:0.85rem">
                    Already have an account?
                    <a href="{{ route('login') }}" style="color:var(--electric);font-weight:600">Sign in</a>
                </p>
            </div>
 
            {{-- Validation errors --}}
            @if($errors->any())
                <div class="alert-dark-error p-3 mb-4 rounded-2">
                    <div style="font-weight:600;font-size:0.85rem;margin-bottom:0.3rem">
                        <i class="bi bi-exclamation-triangle me-1"></i>Please fix the following:
                    </div>
                    <ul style="margin:0;padding-left:1.2rem;font-size:0.82rem">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
 
            {{-- Form --}}
            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf
 
                <div class="mb-3">
                    <label class="form-label-dark" for="name">Full Name *</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-person"></i>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            class="form-control form-control-dark @error('name') border-danger @enderror"
                            placeholder="Ahmad Raza" required autofocus>
                    </div>
                </div>
 
                <div class="mb-3">
                    <label class="form-label-dark" for="email">Email Address *</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="form-control form-control-dark @error('email') border-danger @enderror"
                            placeholder="you@example.com" required>
                    </div>
                </div>
 
                <div class="mb-3">
                    <label class="form-label-dark" for="phone">Phone Number</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-telephone"></i>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                            class="form-control form-control-dark"
                            placeholder="+92-300-1234567">
                    </div>
                </div>
 
                <div class="mb-3">
                    <label class="form-label-dark" for="password">Password *</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-lock"></i>
                        <input type="password" id="password" name="password"
                            class="form-control form-control-dark @error('password') border-danger @enderror"
                            placeholder="Min. 8 characters" required oninput="checkStrength(this.value)">
                    </div>
                    <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                    <div id="strengthText" style="font-size:0.72rem;color:var(--text-faint);margin-top:3px"></div>
                </div>
 
                <div class="mb-4">
                    <label class="form-label-dark" for="password_confirmation">Confirm Password *</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-lock-fill"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control form-control-dark"
                            placeholder="Repeat password" required>
                    </div>
                </div>
 
                <button type="submit" class="btn btn-electric w-100 py-2" id="submitBtn">
                    <i class="bi bi-person-check me-2"></i>Create Account
                </button>
            </form>
 
            <div class="divider-or my-4">or</div>
 
            <div style="background:rgba(0,194,255,0.05);border:1px solid rgba(0,194,255,0.1);border-radius:8px;padding:1rem;text-align:center">
                <div style="font-size:0.78rem;color:var(--text-muted)">
                    By creating an account you agree to our
                    <a href="#" style="color:var(--electric)">Terms of Service</a> and
                    <a href="#" style="color:var(--electric)">Privacy Policy</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
 
@push('scripts')
<script>
function checkStrength(password) {
    const fill = document.getElementById('strengthFill');
    const text = document.getElementById('strengthText');
    let score = 0;
    if (password.length >= 8)  score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^A-Za-z0-9]/.test(password)) score++;
    const levels = [
        { w: '0%',   c: 'var(--danger)',  t: '' },
        { w: '25%',  c: 'var(--danger)',  t: 'Weak' },
        { w: '50%',  c: 'var(--warning)', t: 'Fair' },
        { w: '75%',  c: 'var(--electric)',t: 'Good' },
        { w: '100%', c: 'var(--success)', t: 'Strong' },
    ];
    fill.style.width      = levels[score].w;
    fill.style.background = levels[score].c;
    text.style.color      = levels[score].c;
    text.textContent      = levels[score].t ? '🔒 ' + levels[score].t + ' password' : '';
}
</script>
@endpush