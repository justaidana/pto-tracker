@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 class="page-title">{{ $user->name }}</h1>
            <p class="page-subtitle">{{ $user->email }}</p>
        </div>
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">Edit User</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
        <!-- User Info -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">User Information</h2>
            </div>
            <div style="display: grid; gap: 1rem;">
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Role</div>
                    <span class="badge badge-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'manager' ? 'info' : 'secondary') }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Employment Type</div>
                    <div>{{ $user->employmentType?->name ?? 'Not assigned' }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Status</div>
                    @if($user->invitation_accepted_at)
                        <span class="badge badge-success">Active since {{ $user->invitation_accepted_at->format('M d, Y') }}</span>
                    @else
                        <span class="badge badge-warning">Pending invitation</span>
                    @endif
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Created</div>
                    <div>{{ $user->created_at->format('M d, Y H:i') }}</div>
                </div>
            </div>
        </div>

        <!-- PTO Balances -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">PTO Balances</h2>
            </div>
            @if(count($ptoBalances) > 0)
                @foreach($ptoBalances as $balance)
                    <div style="padding: 0.75rem 0; border-bottom: 1px solid var(--border);">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;">
                            <span>{{ $balance['pto_type_name'] }}</span>
                            <span style="font-weight: 600;">{{ $balance['remaining'] }} {{ $balance['unit'] }} left</span>
                        </div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">
                            {{ $balance['used'] }} of {{ $balance['total'] }} used
                        </div>
                    </div>
                @endforeach
            @else
                <p style="color: var(--text-muted);">No PTO allowances configured</p>
            @endif
        </div>
    </div>

    <!-- Audit Log -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">
            <h2 class="card-title">Audit History</h2>
        </div>
        @if($auditLogs->count() > 0)
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>By</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($auditLogs as $log)
                            <tr>
                                <td>{{ ucfirst(str_replace('_', ' ', $log->action)) }}</td>
                                <td>{{ $log->user?->name ?? 'System' }}</td>
                                <td>{{ $log->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="color: var(--text-muted);">No audit history</p>
        @endif
    </div>

    <div style="margin-top: 1.5rem;">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">← Back to Users</a>
    </div>
@endsection
