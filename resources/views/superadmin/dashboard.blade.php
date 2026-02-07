@extends('layouts.app')

@section('title', 'Superadmin Dashboard')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Platform Overview</h1>
        <p class="page-subtitle">Manage organizations and monitor platform activity</p>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['total_organizations'] }}</div>
                <div class="stat-label">Total Organizations</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon success">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['active_organizations'] }}</div>
                <div class="stat-label">Active Organizations</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon warning">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['pending_organizations'] }}</div>
                <div class="stat-label">Pending Approval</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['total_users'] }}</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">
        <!-- Recent Organizations -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Recent Organizations</h2>
                <a href="{{ route('superadmin.organizations.index') }}" class="btn btn-secondary btn-sm">View All</a>
            </div>
            @if($recentOrganizations->count() > 0)
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrganizations as $org)
                                <tr>
                                    <td>
                                        <a href="{{ route('superadmin.organizations.show', $org) }}" style="color: var(--primary); text-decoration: none; font-weight: 500;">
                                            {{ $org->name }}
                                        </a>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $org->domain }}.restora.com</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $org->status === 'active' ? 'success' : ($org->status === 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($org->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $org->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <p>No organizations yet</p>
                </div>
            @endif
        </div>

        <!-- Recent Users -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Recent Users</h2>
            </div>
            @if($recentUsers->count() > 0)
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Organization</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentUsers as $user)
                                <tr>
                                    <td>
                                        <div style="font-weight: 500;">{{ $user->name }}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $user->email }}</div>
                                    </td>
                                    <td>{{ $user->organization->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $user->role === 'admin' ? 'primary' : ($user->role === 'manager' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <p>No users yet</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">
            <h2 class="card-title">Quick Actions</h2>
        </div>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ route('superadmin.organizations.create') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                Create Organization
            </a>
            <a href="{{ route('superadmin.organizations.index') }}" class="btn btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                Manage Organizations
            </a>
        </div>
    </div>
@endsection
