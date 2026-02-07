@extends('layouts.app')

@section('title', 'Organizations')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Organizations</h1>
        <a href="{{ route('superadmin.organizations.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
            Add Organization
        </a>
    </div>

    <div class="card">
        @if($organizations->count() > 0)
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Organization</th>
                            <th>Domain</th>
                            <th>Users</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($organizations as $organization)
                            <tr>
                                <td>
                                    <a href="{{ route('superadmin.organizations.show', $organization) }}" style="color: var(--primary); text-decoration: none; font-weight: 500;">
                                        {{ $organization->name }}
                                    </a>
                                </td>
                                <td>
                                    <code style="background: var(--bg); padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
                                        {{ $organization->domain }}.restora.com
                                    </code>
                                </td>
                                <td>{{ $organization->users_count }}</td>
                                <td>
                                    <span class="badge badge-{{ $organization->status === 'active' ? 'success' : ($organization->status === 'pending' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($organization->status) }}
                                    </span>
                                </td>
                                <td>{{ $organization->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('superadmin.organizations.show', $organization) }}" class="btn btn-sm btn-secondary">View</a>
                                        <form action="{{ route('superadmin.switch-organization', $organization) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary">Enter</button>
                                        </form>
                                        <a href="{{ route('superadmin.organizations.edit', $organization) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $organizations->links() }}
        @else
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                <p>No organizations yet</p>
                <a href="{{ route('superadmin.organizations.create') }}" class="btn btn-primary">Create First Organization</a>
            </div>
        @endif
    </div>
@endsection
