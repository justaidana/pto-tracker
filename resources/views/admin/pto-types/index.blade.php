@extends('layouts.app')

@section('title', 'PTO Types')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 class="page-title">PTO Types</h1>
            <p class="page-subtitle">Manage time off categories</p>
        </div>
        <a href="{{ route('admin.pto-types.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
            Add Custom Type
        </a>
    </div>

    <div class="card">
        @if($ptoTypes->count() > 0)
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ptoTypes as $type)
                            <tr>
                                <td style="font-weight: 500;">{{ $type->name }}</td>
                                <td style="color: var(--text-muted);">{{ Str::limit($type->description, 50) ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-{{ $type->is_system ? 'info' : 'secondary' }}">
                                        {{ $type->is_system ? 'System' : 'Custom' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $type->is_active ? 'success' : 'secondary' }}">
                                        {{ $type->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('admin.pto-types.edit', $type) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        @if(!$type->is_system && $type->pto_allowances_count === 0)
                                            <form action="{{ route('admin.pto-types.destroy', $type) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this PTO type?')">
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
            <div style="padding: 1rem;">{{ $ptoTypes->links() }}</div>
        @else
            <div class="empty-state">
                <p>No PTO types configured</p>
            </div>
        @endif
    </div>
@endsection
