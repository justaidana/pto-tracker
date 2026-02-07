@extends('layouts.app')

@section('title', 'Edit Organization')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Edit: {{ $organization->name }}</h1>
        <a href="{{ route('superadmin.organizations.show', $organization) }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="card">
        <form action="{{ route('superadmin.organizations.update', $organization) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Organization Name</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $organization->name) }}" required>
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="domain">Subdomain</label>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <input type="text" name="domain" id="domain" class="form-control @error('domain') is-invalid @enderror" value="{{ old('domain', $organization->domain) }}" style="max-width: 200px;">
                    <span style="color: var(--text-muted);">.restora.com</span>
                </div>
                @error('domain')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                    <option value="active" {{ old('status', $organization->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="pending" {{ old('status', $organization->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="suspended" {{ old('status', $organization->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
                @error('status')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Organization</button>
                <a href="{{ route('superadmin.organizations.show', $organization) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

    <!-- Danger Zone -->
    <div class="card" style="margin-top: 1.5rem; border-left: 4px solid var(--danger);">
        <h3 style="color: var(--danger); margin-bottom: 1rem;">Danger Zone</h3>
        <p style="color: var(--text-muted); margin-bottom: 1rem;">Deleting an organization will permanently remove all associated data. This action cannot be undone.</p>
        <form action="{{ route('superadmin.organizations.destroy', $organization) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this organization? This action cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete Organization</button>
        </form>
    </div>
@endsection
