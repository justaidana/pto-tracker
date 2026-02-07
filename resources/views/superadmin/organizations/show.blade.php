@extends('layouts.app')

@section('title', $organization->name)

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $organization->name }}</h1>
            <p class="page-subtitle">
                <code style="background: var(--bg); padding: 0.25rem 0.5rem; border-radius: 4px;">{{ $organization->domain }}.restora.com</code>
                <span class="badge badge-{{ $organization->status === 'active' ? 'success' : ($organization->status === 'pending' ? 'warning' : 'danger') }}" style="margin-left: 0.5rem;">
                    {{ ucfirst($organization->status) }}
                </span>
            </p>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <form action="{{ route('superadmin.switch-organization', $organization) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">Enter Organization</button>
            </form>
            <a href="{{ route('superadmin.organizations.edit', $organization) }}" class="btn btn-secondary">Edit</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['total_users'] }}</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon warning">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['admins'] }}</div>
                <div class="stat-label">Admins</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['managers'] }}</div>
                <div class="stat-label">Managers</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon success">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['staff'] }}</div>
                <div class="stat-label">Staff</div>
            </div>
        </div>
    </div>

    <!-- Recent Users -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">
            <h2 class="card-title">Users</h2>
        </div>
        @if($organization->users->count() > 0)
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($organization->users as $user)
                            <tr>
                                <td style="font-weight: 500;">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge badge-{{ $user->role === 'admin' ? 'primary' : ($user->role === 'manager' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    @if($user->invitation_accepted_at)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-warning">Pending</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <p>No users in this organization</p>
            </div>
        @endif
    </div>

    <!-- Back Link -->
    <div style="margin-top: 1.5rem;">
        <a href="{{ route('superadmin.organizations.index') }}" class="btn btn-secondary">← Back to Organizations</a>
    </div>
@endsection
