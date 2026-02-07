@extends('layouts.app')

@section('title', 'My Team')

@section('content')
    <div class="page-header">
        <h1 class="page-title">My Team</h1>
        <p class="page-subtitle">Manage your supervisees</p>
    </div>

    <div class="card">
        @if($supervisees->count() > 0)
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Employment Type</th>
                            <th>Pending Requests</th>
                            <th>Since</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($supervisees as $employee)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div style="width: 36px; height: 36px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.875rem;">
                                            {{ substr($employee->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 500;">{{ $employee->name }}</div>
                                            <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $employee->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $employee->employmentType?->name ?? '-' }}</td>
                                <td>
                                    @php
                                        $pendingCount = $employee->ptoRequests()->pending()->count();
                                    @endphp
                                    @if($pendingCount > 0)
                                        <span class="badge badge-warning">{{ $pendingCount }}</span>
                                    @else
                                        <span class="badge badge-secondary">0</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $relationship = $employee->managerRelationships()->where('manager_id', auth()->id())->where('is_current', true)->first();
                                    @endphp
                                    {{ $relationship ? $relationship->created_at->format('M d, Y') : '-' }}
                                </td>
                                <td>
                                    <a href="{{ route('manager.supervisees.show', $employee) }}" class="btn btn-secondary btn-sm">View Details</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="padding: 1rem;">{{ $supervisees->links() }}</div>
        @else
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                <p>No team members yet</p>
                <p style="font-size: 0.875rem; color: var(--text-muted);">Team members will appear here when they select you as their manager.</p>
            </div>
        @endif
    </div>
@endsection
