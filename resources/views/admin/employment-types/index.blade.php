@extends('layouts.app')

@section('title', 'Employment Types')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 class="page-title">Employment Types</h1>
            <p class="page-subtitle">Manage employment classifications</p>
        </div>
        <a href="{{ route('admin.employment-types.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
            Add Type
        </a>
    </div>

    <div class="card">
        @if($employmentTypes->count() > 0)
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Users</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employmentTypes as $type)
                            <tr>
                                <td style="font-weight: 500;">{{ $type->name }}</td>
                                <td style="color: var(--text-muted);">{{ $type->description ?? '-' }}</td>
                                <td>{{ $type->users_count }}</td>
                                <td>
                                    <span class="badge badge-{{ $type->is_active ? 'success' : 'secondary' }}">
                                        {{ $type->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('admin.employment-types.edit', $type) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        @if($type->users_count === 0)
                                            <form action="{{ route('admin.employment-types.destroy', $type) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="padding: 1rem;">{{ $employmentTypes->links() }}</div>
        @else
            <div class="empty-state">
                <p>No employment types configured</p>
                <a href="{{ route('admin.employment-types.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Create First Type</a>
            </div>
        @endif
    </div>
@endsection
