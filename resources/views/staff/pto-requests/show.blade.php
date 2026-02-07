@extends('layouts.app')

@section('title', 'PTO Request Details')

@section('content')
    <div class="page-header">
        <h1 class="page-title">PTO Request</h1>
        <p class="page-subtitle">{{ $ptoRequest->ptoType->name }} • {{ $ptoRequest->start_date->format('M d, Y') }} - {{ $ptoRequest->end_date->format('M d, Y') }}</p>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Request Details</h2>
                <span class="badge badge-{{ $ptoRequest->status === 'approved' ? 'success' : ($ptoRequest->status === 'pending' ? 'warning' : ($ptoRequest->status === 'rejected' ? 'danger' : 'secondary')) }}" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                    {{ ucfirst($ptoRequest->status) }}
                </span>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">PTO Type</div>
                    <div style="font-weight: 500;">{{ $ptoRequest->ptoType->name }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Hours</div>
                    <div style="font-weight: 500;">{{ $ptoRequest->hours_requested }}</div>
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
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Submitted</div>
                    <div style="font-weight: 500;">{{ $ptoRequest->created_at->format('M d, Y H:i') }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Marked as Taken</div>
                    <div style="font-weight: 500;">{{ $ptoRequest->is_taken ? 'Yes' : 'No' }}</div>
                </div>
            </div>

            @if($ptoRequest->notes)
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Notes</div>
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
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Actions</h2>
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                @if($ptoRequest->canBeCancelled())
                    <form action="{{ route('staff.pto-requests.cancel', $ptoRequest) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this request?')">
                        @csrf
                        <button type="submit" class="btn btn-danger" style="width: 100%;">Cancel Request</button>
                    </form>
                @endif

                @if($ptoRequest->canBeMarkedAsTaken())
                    <form action="{{ route('staff.pto-requests.mark-as-taken', $ptoRequest) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success" style="width: 100%;">Mark as Taken</button>
                    </form>
                @endif

                <a href="{{ route('staff.pto-requests.index') }}" class="btn btn-secondary" style="width: 100%;">← Back to Requests</a>
            </div>
        </div>
    </div>
@endsection
