@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <div class="page-header">
        <h1 class="page-title">{{ $user->name }}</h1>
        <p class="page-subtitle">{{ $user->email }}</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <!-- Employee Info -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Employee Information</h2>
            </div>
            <div style="display: grid; gap: 1rem;">
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Employment Type</div>
                    <div>{{ $user->employmentType?->name ?? 'Not assigned' }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Reporting Since</div>
                    <div>{{ $user->managerRelationships()->current()->first()?->created_at->format('M d, Y') ?? '-' }}</div>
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

    <!-- Pending Requests -->
    @if($pendingRequests->count() > 0)
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h2 class="card-title">Pending Requests</h2>
            </div>
            @foreach($pendingRequests as $request)
                <div style="padding: 1rem; background: var(--bg); border-radius: 0.5rem; margin-bottom: 0.75rem; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-weight: 500;">{{ $request->ptoType->name }}</div>
                        <div style="font-size: 0.875rem; color: var(--text-muted);">
                            {{ $request->start_date->format('M d') }} - {{ $request->end_date->format('M d, Y') }} • {{ $request->hours_requested }} hours
                        </div>
                    </div>
                    <a href="{{ route('manager.approvals.show', $request) }}" class="btn btn-primary btn-sm">Review</a>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Recent Requests -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">
            <h2 class="card-title">PTO History</h2>
        </div>
        @if($recentRequests->count() > 0)
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Dates</th>
                            <th>Hours</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentRequests as $request)
                            <tr>
                                <td>{{ $request->ptoType->name }}</td>
                                <td>{{ $request->start_date->format('M d') }} - {{ $request->end_date->format('M d') }}</td>
                                <td>{{ $request->hours_requested }}</td>
                                <td>
                                    <span class="badge badge-{{ $request->status === 'approved' ? 'success' : ($request->status === 'rejected' ? 'danger' : 'secondary') }}">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </td>
                                <td>{{ $request->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="color: var(--text-muted);">No PTO history</p>
        @endif
    </div>

    <div style="margin-top: 1.5rem;">
        <a href="{{ route('manager.supervisees.index') }}" class="btn btn-secondary">← Back to Team</a>
    </div>
@endsection
