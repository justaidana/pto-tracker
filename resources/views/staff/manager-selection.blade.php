@extends('layouts.app')

@section('title', 'Select Manager')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Select Your Manager</h1>
        <p class="page-subtitle">Choose who will approve your PTO requests</p>
    </div>

    @if($currentManager)
        <div class="card" style="margin-bottom: 1.5rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="width: 48px; height: 48px; background: var(--success); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                    {{ substr($currentManager->name, 0, 1) }}
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Current Manager</div>
                    <div style="font-weight: 600;">{{ $currentManager->name }}</div>
                    <div style="font-size: 0.875rem; color: var(--text-muted);">{{ $currentManager->email }}</div>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Available Managers</h2>
        </div>

        @if($managers->count() > 0)
            <form method="POST" action="{{ route('staff.manager-selection.store') }}">
                @csrf
                <div style="display: grid; gap: 0.75rem;">
                    @foreach($managers as $manager)
                        <label style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--bg); border-radius: 0.5rem; cursor: pointer; {{ $currentManager && $currentManager->id === $manager->id ? 'border: 2px solid var(--success);' : 'border: 2px solid transparent;' }}">
                            <input type="radio" name="manager_id" value="{{ $manager->id }}" {{ $currentManager && $currentManager->id === $manager->id ? 'checked' : '' }} required>
                            <div style="width: 40px; height: 40px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                {{ substr($manager->name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-weight: 500;">{{ $manager->name }}</div>
                                <div style="font-size: 0.875rem; color: var(--text-muted);">{{ $manager->email }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>

                @error('manager_id')
                    <div class="form-error" style="margin-top: 0.5rem;">{{ $message }}</div>
                @enderror

                <div style="margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary">
                        {{ $currentManager ? 'Change Manager' : 'Select Manager' }}
                    </button>
                </div>
            </form>
        @else
            <div class="empty-state">
                <p>No managers available</p>
                <p style="font-size: 0.875rem; color: var(--text-muted);">Please contact your administrator.</p>
            </div>
        @endif
    </div>
@endsection
