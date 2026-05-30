<!-- =====================================================================
    resources/views/dashboard/profile.blade.php
=====================================================================  -->
@extends('layouts.app')
@section('title', 'My Profile — SwiftShip')
 
@section('content')
<div class="page-header">
    <div class="container">
        <div class="section-eyebrow mb-1">Account</div>
        <h1 style="font-size:1.5rem;margin:0"><i class="bi bi-person me-2" style="color:var(--electric)"></i>My Profile</h1>
    </div>
</div>
 
<div class="container py-4" style="max-width:640px">
    <div class="card-dark p-4" style="position:relative;overflow:hidden">
        <div style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--electric),rgba(0,194,255,0))"></div>
 
        @if(session('success'))
            <div class="alert-dark-success p-3 mb-4 rounded-2" style="font-size:0.85rem">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif
 
        @if($errors->any())
            <div class="alert-dark-error p-3 mb-4 rounded-2" style="font-size:0.83rem">
                @foreach($errors->all() as $err)<div>• {{ $err }}</div>@endforeach
            </div>
        @endif
 
        <form method="POST" action="{{ route('dashboard.profile.update') }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label-dark">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="form-control form-control-dark" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-dark">Email</label>
                    <input type="email" value="{{ $user->email }}"
                           class="form-control form-control-dark" disabled
                           style="opacity:0.5;cursor:not-allowed">
                    <div style="font-size:0.72rem;color:var(--text-faint);margin-top:3px">Email cannot be changed</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label-dark">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="form-control form-control-dark" placeholder="+92-300-0000000">
                </div>
                <div class="col-md-6">
                    <label class="form-label-dark">City</label>
                    <input type="text" name="city" value="{{ old('city', $user->city) }}"
                           class="form-control form-control-dark" placeholder="e.g. Peshawar">
                </div>
                <div class="col-12">
                    <label class="form-label-dark">Address</label>
                    <textarea name="address" rows="2" class="form-control form-control-dark"
                              placeholder="Street address">{{ old('address', $user->address) }}</textarea>
                </div>
                <div class="col-12 pt-1">
                    <button type="submit" class="btn btn-electric px-5 py-2">
                        <i class="bi bi-check-circle me-2"></i>Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection