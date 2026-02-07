@extends('layouts.app')

@section('title', 'Staff Dashboard')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Welcome back, {{ auth()->user()->name }}</h1>
        <p class="page-subtitle">Manage your time off and maintain a healthy work-life balance</p>
    </div>

    @if(!$currentManager)
        <div class="alert alert-error">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 20px; height: 20px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            <span>Please <a href="{{ route('staff.manager-selection') }}" style="color: inherit; text-decoration: underline;">select a manager</a> before submitting PTO requests.</span>
        </div>
    @else
        <div class="card" style="margin-bottom: 1.5rem; padding: 1rem 1.5rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="width: 48px; height: 48px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 1.25rem;">
                    {{ substr($currentManager->name, 0, 1) }}
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Your Manager</div>
                    <div style="font-weight: 600;">{{ $currentManager->name }}</div>
                </div>
                <a href="{{ route('staff.manager-selection') }}" class="btn btn-secondary btn-sm" style="margin-left: auto;">Change Manager</a>
            </div>
        </div>
    @endif

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon warning">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $pendingRequests }}</div>
                <div class="stat-label">Pending Requests</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
            </div>
            <div>
                <div class="stat-value">{{ $upcomingPto->count() }}</div>
                <div class="stat-label">Upcoming PTO</div>
            </div>
        </div>
    </div>

    <!-- PTO Balances -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">PTO Balances ({{ now()->year }})</h2>
            @if($currentManager)
                <a href="{{ route('staff.pto-requests.create') }}" class="btn btn-primary btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    Request PTO
                </a>
            @endif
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
                            <span>{{ $balance['used'] }} / {{ $balance['total'] }} {{ $balance['unit'] }} used</span>
                            <span class="balance-remaining">{{ $balance['remaining'] }} remaining</span>
                        </div>
                        @if($balance['allow_rollover'])
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">
                                ✓ Rollover enabled
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                <p>No PTO allowances configured for your employment type.</p>
                <p style="font-size: 0.875rem;">Please contact your administrator.</p>
            </div>
        @endif
    </div>

    <!-- Ready to Take Quick Actions -->
    @if($readyToTake->count() > 0)
        <div class="card" style="border-left: 4px solid var(--success);">
            <div class="card-header">
                <h2 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 20px; height: 20px; margin-right: 0.5rem; color: var(--success);">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Ready to Mark as Taken
                </h2>
                <span class="badge badge-success">{{ $readyToTake->count() }}</span>
            </div>
            <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 1rem;">These approved PTOs have started. Mark them as taken to complete the records.</p>
            @foreach($readyToTake as $pto)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--bg); border-radius: 0.5rem; margin-bottom: 0.75rem;">
                    <div>
                        <div style="font-weight: 600;">{{ $pto->ptoType->name }}</div>
                        <div style="font-size: 0.875rem; color: var(--text-muted);">
                            {{ $pto->start_date->format('M d, Y') }} - {{ $pto->end_date->format('M d, Y') }} • {{ $pto->hours_requested }} hours
                        </div>
                    </div>
                    <form action="{{ route('staff.pto-requests.mark-as-taken', $pto) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 14px; height: 14px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Mark as Taken
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Upcoming PTO Quick Action -->
    @if($upcomingPto->count() > 0)
        <div class="card" style="border-left: 4px solid var(--primary);">
            <div class="card-header">
                <h2 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 20px; height: 20px; margin-right: 0.5rem; color: var(--primary);">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Upcoming PTO
                </h2>
                <span class="badge badge-primary">{{ $upcomingPto->count() }}</span>
            </div>
            <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 1rem;">Your approved time off coming up.</p>
            @foreach($upcomingPto as $pto)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--bg); border-radius: 0.5rem; margin-bottom: 0.75rem;">
                    <div>
                        <div style="font-weight: 600;">{{ $pto->ptoType->name }}</div>
                        <div style="font-size: 0.875rem; color: var(--text-muted);">
                            {{ $pto->start_date->format('M d, Y') }} - {{ $pto->end_date->format('M d, Y') }} • {{ $pto->hours_requested }} hours
                        </div>
                        <div style="font-size: 0.75rem; color: var(--primary); margin-top: 0.25rem;">
                            Starts {{ $pto->start_date->diffForHumans() }}
                        </div>
                    </div>
                    <a href="{{ route('staff.pto-requests.show', $pto) }}" class="btn btn-secondary btn-sm">View Details</a>
                </div>
            @endforeach
        </div>
    @endif

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 1.5rem;">
        <!-- Recent Requests -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Recent Requests</h2>
                <a href="{{ route('staff.pto-requests.index') }}" class="btn btn-secondary btn-sm">View All</a>
            </div>
            @if($recentRequests->count() > 0)
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Dates</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentRequests as $request)
                                <tr>
                                    <td>{{ $request->ptoType->name }}</td>
                                    <td>{{ $request->start_date->format('M d') }} - {{ $request->end_date->format('M d') }}</td>
                                    <td>
                                        <span class="badge badge-{{ $request->status === 'approved' ? 'success' : ($request->status === 'pending' ? 'warning' : ($request->status === 'rejected' ? 'danger' : 'secondary')) }}">
                                            {{ ucfirst($request->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <p>No requests yet</p>
                </div>
            @endif
        </div>
    </div>
@endsection
