@extends('layouts.app')

@section('title', 'Manager Dashboard')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Welcome, {{ auth()->user()->name }}</h1>
        <p class="page-subtitle">Take care of your team and help them thrive</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon warning">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $pendingApprovalsCount }}</div>
                <div class="stat-label">Pending Approvals</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $superviseesCount }}</div>
                <div class="stat-label">Team Members</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon info">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $ownPendingRequests }}</div>
                <div class="stat-label">My Pending Requests</div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem;">
        <!-- Pending Approvals -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Pending Approvals</h2>
                <a href="{{ route('manager.approvals.index') }}" class="btn btn-secondary btn-sm">View All</a>
            </div>
            @if($pendingApprovals->count() > 0)
                @foreach($pendingApprovals as $request)
                    <div style="padding: 1rem; background: var(--bg); border-radius: 0.5rem; margin-bottom: 0.75rem; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-weight: 600;">{{ $request->user->name }}</div>
                            <div style="font-size: 0.875rem; color: var(--text-muted);">
                                {{ $request->ptoType->name }} • {{ $request->start_date->format('M d') }} - {{ $request->end_date->format('M d') }}
                            </div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">
                                {{ $request->hours_requested }} hours
                            </div>
                        </div>
                        <div class="row-actions">
                            <a href="{{ route('manager.approvals.show', $request) }}" class="btn btn-primary btn-sm">Review</a>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <p>No pending approvals</p>
                </div>
            @endif
        </div>

        <!-- Team Members -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">My Team</h2>
                <a href="{{ route('manager.supervisees.index') }}" class="btn btn-secondary btn-sm">View All</a>
            </div>
            @if($supervisees->count() > 0)
                @foreach($supervisees->take(5) as $member)
                    <div style="padding: 0.75rem; display: flex; align-items: center; gap: 0.75rem; border-bottom: 1px solid var(--border);">
                        <div style="width: 36px; height: 36px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.875rem;">
                            {{ substr($member->name, 0, 1) }}
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 500;">{{ $member->name }}</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $member->employmentType?->name ?? 'No type assigned' }}</div>
                        </div>
                        <a href="{{ route('manager.supervisees.show', $member) }}" class="btn btn-secondary btn-sm">View</a>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <p>No team members yet</p>
                    <p style="font-size: 0.875rem;">Team members will appear here when they select you as their manager.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- My PTO Balances -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">
            <h2 class="card-title">My PTO Balances</h2>
            <a href="{{ route('staff.pto-requests.create') }}" class="btn btn-primary btn-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                Request PTO
            </a>
        </div>
        @if(count($ptoBalances) > 0)
            <div class="balance-grid">
                @foreach($ptoBalances as $balance)
                    @php
                        $percentage = $balance['total'] > 0 ? (($balance['total'] - $balance['used']) / $balance['total']) * 100 : 0;
                        $fillClass = $percentage > 50 ? '' : ($percentage > 25 ? 'low' : 'critical');
                    @endphp
                    <div class="balance-card">
                        <div class="balance-type">{{ $balance['pto_type_name'] }}</div>
                        <div class="balance-bar">
                            <div class="balance-fill {{ $fillClass }}" style="width: {{ max(0, min(100, $percentage)) }}%;"></div>
                        </div>
                        <div class="balance-details">
                            <span>{{ $balance['used'] }} / {{ $balance['total'] }} {{ $balance['unit'] }}</span>
                            <span class="balance-remaining">{{ $balance['remaining'] }} left</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <p>No PTO allowances configured</p>
            </div>
        @endif
    </div>

    <!-- Recent Actions -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">
            <h2 class="card-title">Recent Actions</h2>
        </div>
        @if($recentActions->count() > 0)
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Type</th>
                            <th>Decision</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentActions as $action)
                            <tr>
                                <td>{{ $action->user->name }}</td>
                                <td>{{ $action->ptoType->name }}</td>
                                <td><span class="badge badge-{{ $action->status === 'approved' ? 'success' : 'danger' }}">{{ ucfirst($action->status) }}</span></td>
                                <td>{{ $action->approved_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <p>No recent actions</p>
            </div>
        @endif
    </div>
@endsection
