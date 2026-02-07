@extends('layouts.app')

@section('title', 'Review PTO Request')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Review PTO Request</h1>
        <p class="page-subtitle">{{ $ptoRequest->user->name }} • {{ $ptoRequest->ptoType->name }}</p>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        <!-- Request Details -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Request Details</h2>
                <span class="badge badge-{{ $ptoRequest->status === 'approved' ? 'success' : ($ptoRequest->status === 'pending' ? 'warning' : ($ptoRequest->status === 'rejected' ? 'danger' : 'secondary')) }}" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                    {{ ucfirst($ptoRequest->status) }}
                </span>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Employee</div>
                    <div style="font-weight: 500;">{{ $ptoRequest->user->name }}</div>
                    <div style="font-size: 0.875rem; color: var(--text-muted);">{{ $ptoRequest->user->email }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">PTO Type</div>
                    <div style="font-weight: 500;">{{ $ptoRequest->ptoType->name }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Start Date</div>
                    <div style="font-weight: 500;">{{ $ptoRequest->start_date->format('F d, Y') }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">End Date</div>
                    <div style="font-weight: 500;">{{ $ptoRequest->end_date->format('F d, Y') }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Hours Requested</div>
                    <div style="font-weight: 500;">{{ $ptoRequest->hours_requested }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Submitted</div>
                    <div style="font-weight: 500;">{{ $ptoRequest->created_at->format('M d, Y H:i') }}</div>
                </div>
            </div>

            @if($ptoRequest->notes)
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Employee Notes</div>
                    <p>{{ $ptoRequest->notes }}</p>
                </div>
            @endif

            @if($ptoRequest->status !== 'pending')
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Decision</div>
                    @if($ptoRequest->approver)
                        <p><strong>{{ ucfirst($ptoRequest->status) }}</strong> by {{ $ptoRequest->approver->name }} on {{ $ptoRequest->approved_at->format('M d, Y H:i') }}</p>
                    @endif
                    @if($ptoRequest->approval_notes)
                        <p style="margin-top: 0.5rem; color: var(--text-muted);">{{ $ptoRequest->approval_notes }}</p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Actions Sidebar -->
        <div>
            <!-- Employee Balance -->
            <div class="card" style="margin-bottom: 1rem;">
                <div class="card-header">
                    <h2 class="card-title">Employee Balance</h2>
                </div>
                @if($ptoBalance)
                    @php
                        $percentage = $ptoBalance['total'] > 0 ? (($ptoBalance['total'] - $ptoBalance['used']) / $ptoBalance['total']) * 100 : 0;
                    @endphp
                    <div style="font-weight: 500;">{{ $ptoRequest->ptoType->name }}</div>
                    <div style="font-size: 1.5rem; font-weight: 600; color: var(--success); margin: 0.5rem 0;">
                        {{ $ptoBalance['remaining'] }} {{ $ptoBalance['unit'] }} available
                    </div>
                    <div style="font-size: 0.875rem; color: var(--text-muted);">
                        {{ $ptoBalance['used'] }} of {{ $ptoBalance['total'] }} used this year
                    </div>
                    @if($ptoRequest->hours_requested > $ptoBalance['remaining'])
                        <div style="margin-top: 0.75rem; padding: 0.75rem; background: rgba(239, 68, 68, 0.1); border-radius: 0.5rem; color: var(--danger); font-size: 0.875rem;">
                            ⚠️ Request exceeds available balance!
                        </div>
                    @endif
                @else
                    <p style="color: var(--text-muted);">No balance data available</p>
                @endif
            </div>

            @if($ptoRequest->status === 'pending')
                <!-- Approve Form -->
                <div class="card" style="margin-bottom: 1rem;">
                    <form method="POST" action="{{ route('manager.approvals.approve', $ptoRequest) }}">
                        @csrf
                        <div class="form-group">
                            <label for="approve_notes" class="form-label">Approval Notes (Optional)</label>
                            <textarea name="notes" id="approve_notes" class="form-textarea" rows="2" placeholder="Add a note..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success" style="width: 100%;">Approve Request</button>
                    </form>
                </div>

                <!-- Reject Form -->
                <div class="card">
                    <form method="POST" action="{{ route('manager.approvals.reject', $ptoRequest) }}">
                        @csrf
                        <div class="form-group">
                            <label for="reject_notes" class="form-label">Rejection Reason</label>
                            <textarea name="notes" id="reject_notes" class="form-textarea" rows="2" placeholder="Provide a reason..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger" style="width: 100%;">Reject Request</button>
                    </form>
                </div>
            @endif

            <a href="{{ route('manager.approvals.index') }}" class="btn btn-secondary" style="width: 100%; margin-top: 1rem;">← Back to Approvals</a>
        </div>
    </div>
@endsection
