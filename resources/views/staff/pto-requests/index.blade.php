@extends('layouts.app')

@section('title', 'My PTO Requests')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 class="page-title">My PTO Requests</h1>
            <p class="page-subtitle">View and manage your time off requests</p>
        </div>
        @if(auth()->user()->current_manager)
            <a href="{{ route('staff.pto-requests.create') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                New Request
            </a>
        @endif
    </div>

    <!-- Filters -->
    <div class="card" style="padding: 1rem;">
        <form method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: end;">
            <div style="min-width: 150px;">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div style="min-width: 150px;">
                <label class="form-label">Year</label>
                <select name="year" class="form-select">
                    @for($y = now()->year + 1; $y >= now()->year - 2; $y--)
                        <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>
    </div>

    <div class="card">
        @if($requests->count() > 0)
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Dates</th>
                            <th>Hours</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $request)
                            <tr>
                                <td style="font-weight: 500;">{{ $request->ptoType->name }}</td>
                                <td>
                                    {{ $request->start_date->format('M d, Y') }}
                                    @if($request->start_date != $request->end_date)
                                        - {{ $request->end_date->format('M d, Y') }}
                                    @endif
                                </td>
                                <td>{{ $request->hours_requested }}</td>
                                <td>
                                    <span class="badge badge-{{ $request->status === 'approved' ? 'success' : ($request->status === 'pending' ? 'warning' : ($request->status === 'rejected' ? 'danger' : 'secondary')) }}">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                    @if($request->is_taken)
                                        <span class="badge badge-info">Taken</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('staff.pto-requests.show', $request) }}" class="btn btn-secondary btn-sm">View</a>
                                        @if($request->canBeCancelled())
                                            <form action="{{ route('staff.pto-requests.cancel', $request) }}" method="POST" style="display: inline;" onsubmit="return confirm('Cancel this request?')">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                            </form>
                                        @endif
                                        @if($request->canBeMarkedAsTaken())
                                            <form action="{{ route('staff.pto-requests.mark-as-taken', $request) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">Mark Taken</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="padding: 1rem;">{{ $requests->withQueryString()->links() }}</div>
        @else
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                <p>No PTO requests found</p>
                @if(auth()->user()->current_manager)
                    <a href="{{ route('staff.pto-requests.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Submit Your First Request</a>
                @endif
            </div>
        @endif
    </div>
@endsection
