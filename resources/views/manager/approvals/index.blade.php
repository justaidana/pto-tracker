@extends('layouts.app')

@section('title', 'PTO Approvals')

@section('content')
    <div class="page-header">
        <h1 class="page-title">PTO Approvals</h1>
        <p class="page-subtitle">Review and approve team PTO requests</p>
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
                            <th>Employee</th>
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
                                <td>
                                    <div style="font-weight: 500;">{{ $request->user->name }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $request->user->email }}</div>
                                </td>
                                <td>{{ $request->ptoType->name }}</td>
                                <td>
                                    {{ $request->start_date->format('M d') }}
                                    @if($request->start_date != $request->end_date)
                                        - {{ $request->end_date->format('M d') }}
                                    @endif
                                </td>
                                <td>{{ $request->hours_requested }}</td>
                                <td>
                                    <span class="badge badge-{{ $request->status === 'approved' ? 'success' : ($request->status === 'pending' ? 'warning' : ($request->status === 'rejected' ? 'danger' : 'secondary')) }}">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('manager.approvals.show', $request) }}" class="btn btn-{{ $request->status === 'pending' ? 'primary' : 'secondary' }} btn-sm">
                                            {{ $request->status === 'pending' ? 'Review' : 'View' }}
                                        </a>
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
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <p>No PTO requests found</p>
            </div>
        @endif
    </div>
@endsection
