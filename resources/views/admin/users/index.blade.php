<!-- =====================================================================
    resources/views/admin/users/index.blade.php
=====================================================================  -->
@extends('layouts.admin')
@section('title', 'Customers — Admin SwiftShip')
 
@section('content')
 
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <div class="section-eyebrow mb-1">Users</div>
        <h1 style="font-size:1.4rem;margin:0">Customers</h1>
    </div>
    <div style="font-size:0.82rem;color:var(--text-muted)">{{ $users->total() }} registered users</div>
</div>
 
<div class="card-dark p-3 mb-4">
    <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex gap-3 flex-wrap align-items-end">
        <div style="flex:1;min-width:200px">
            <label class="form-label-dark mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control form-control-dark" placeholder="Name or email...">
        </div>
        <div style="min-width:140px">
            <label class="form-label-dark mb-1">Role</label>
            <select name="role" class="form-select form-select-dark">
                <option value="">All Roles</option>
                <option value="customer" {{ request('role')==='customer' ? 'selected' : '' }}>Customer</option>
                <option value="admin"    {{ request('role')==='admin'    ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-electric px-4 py-2">Filter</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-electric px-4 py-2">Clear</a>
        </div>
    </form>
</div>
 
<div class="card-dark">
    <div style="overflow-x:auto">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Orders</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.65rem">
                            <div style="width:34px;height:34px;border-radius:50%;background:rgba(0,194,255,0.12);display:flex;align-items:center;justify-content:center;font-size:0.8rem;color:var(--electric);flex-shrink:0;font-weight:700">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:0.875rem">{{ $user->name }}</div>
                                <div style="font-size:0.73rem;color:var(--text-faint)">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="color:var(--text-muted);font-size:0.83rem">{{ $user->phone ?? '—' }}</td>
                    <td style="color:var(--text-muted);font-size:0.83rem">{{ $user->city ?? '—' }}</td>
                    <td>
                        <span class="status-badge {{ $user->role==='admin' ? 'badge-accent' : 'badge-electric' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td style="color:var(--text-muted);font-size:0.83rem">{{ $user->created_at->format('d M Y') }}</td>
                    <td style="font-weight:600;font-size:0.875rem">{{ $user->orders->count() }}</td>
                    <td>
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-electric btn-sm px-3" style="font-size:0.75rem">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;color:var(--text-faint);padding:3rem">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div style="padding:1rem;border-top:1px solid var(--navy-border);display:flex;justify-content:center">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
 
@endsection