@extends('layouts.app')

@section('title', 'New PTO Request')

@section('content')
    <div class="page-header">
        <h1 class="page-title">New PTO Request</h1>
        <p class="page-subtitle">Submit a time off request to your manager</p>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        <div class="card">
            <form method="POST" action="{{ route('staff.pto-requests.store') }}">
                @csrf

                <div class="form-group">
                    <label for="pto_type_id" class="form-label">PTO Type</label>
                    <select name="pto_type_id" id="pto_type_id" class="form-select" required>
                        <option value="">Select type</option>
                        @foreach($ptoTypes as $type)
                            <option value="{{ $type->id }}" {{ old('pto_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('pto_type_id')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-input" value="{{ old('start_date') }}" min="{{ now()->format('Y-m-d') }}" required>
                        @error('start_date')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" name="end_date" id="end_date" class="form-input" value="{{ old('end_date') }}" min="{{ now()->format('Y-m-d') }}" required>
                        @error('end_date')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="amount_requested" class="form-label">Time Requested</label>
                        <input type="number" name="amount_requested" id="amount_requested" class="form-input" value="{{ old('amount_requested') }}" step="0.5" min="0.5" required>
                        @error('amount_requested')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="unit" class="form-label">Unit</label>
                        <select name="unit" id="unit" class="form-select" required>
                            <option value="days" {{ old('unit', 'days') === 'days' ? 'selected' : '' }}>Days</option>
                            <option value="hours" {{ old('unit') === 'hours' ? 'selected' : '' }}>Hours</option>
                        </select>
                    </div>
                </div>
                <small style="color: var(--text-muted); display: block; margin-top: -0.5rem; margin-bottom: 1rem;">1 day = 8 hours</small>

                <div class="form-group">
                    <label for="notes" class="form-label">Notes (Optional)</label>
                    <textarea name="notes" id="notes" class="form-textarea" placeholder="Add any additional information...">{{ old('notes') }}</textarea>
                    @error('notes')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                    <a href="{{ route('staff.pto-requests.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>

        <!-- Balances Sidebar -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Your Balances</h2>
            </div>
            @if(count($ptoBalances ?? []) > 0)
                @foreach($ptoBalances as $balance)
                    <div style="padding: 0.75rem 0; border-bottom: 1px solid var(--border);">
                        <div style="font-weight: 500;">{{ $balance['pto_type_name'] }}</div>
                        <div style="font-size: 1.25rem; font-weight: 600; color: var(--success);">
                            {{ $balance['remaining'] }} {{ $balance['unit'] }}
                        </div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">
                            {{ $balance['used'] }} used of {{ $balance['total'] }}
                        </div>
                    </div>
                @endforeach
            @else
                <p style="color: var(--text-muted);">No balances available</p>
            @endif
        </div>
    </div>
@endsection
