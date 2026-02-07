@extends('layouts.app')

@section('title', 'Create Organization')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Create Organization</h1>
        <a href="{{ route('superadmin.organizations.index') }}" class="btn btn-secondary">Back to Organizations</a>
    </div>

    <div class="card">
        <form action="{{ route('superadmin.organizations.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Organization Name</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="domain">Subdomain</label>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <input type="text" name="domain" id="domain" class="form-control @error('domain') is-invalid @enderror" value="{{ old('domain') }}" placeholder="acme" style="max-width: 200px;">
                    <span style="color: var(--text-muted);">.restora.com</span>
                </div>
                <small style="color: var(--text-muted);">Leave empty to auto-generate from name</small>
                @error('domain')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
                @error('status')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <hr style="margin: 2rem 0; border-color: var(--border);">

            <h3 style="margin-bottom: 1rem;">Organization Admin</h3>

            <div class="form-group">
                <label for="admin_name">Admin Name</label>
                <input type="text" name="admin_name" id="admin_name" class="form-control @error('admin_name') is-invalid @enderror" value="{{ old('admin_name') }}" required>
                @error('admin_name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="admin_email">Admin Email</label>
                <input type="email" name="admin_email" id="admin_email" class="form-control @error('admin_email') is-invalid @enderror" value="{{ old('admin_email') }}" required>
                <small style="color: var(--text-muted);">An invitation will be sent to this email</small>
                @error('admin_email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Organization</button>
                <a href="{{ route('superadmin.organizations.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
