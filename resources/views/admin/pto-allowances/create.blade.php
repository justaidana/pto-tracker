@extends('layouts.app')

@section('title', 'Add PTO Allowance')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Add PTO Allowance</h1>
    </div>

    <div class="card" style="max-width: 600px;">
        <form method="POST" action="{{ route('admin.pto-allowances.store') }}">
            @csrf

            <div class="form-group">
                <label for="employment_type_id" class="form-label">Employment Type</label>
                <select name="employment_type_id" id="employment_type_id" class="form-select" required>
                    <option value="">Select type</option>
                    @foreach($employmentTypes as $type)
                        <option value="{{ $type->id }}" {{ old('employment_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                </select>
                @error('employment_type_id')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="pto_type_id" class="form-label">PTO Type</label>
                <select name="pto_type_id" id="pto_type_id" class="form-select" required>
                    <option value="">Select PTO type</option>
                    @foreach($ptoTypes as $type)
                        <option value="{{ $type->id }}" {{ old('pto_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                </select>
                @error('pto_type_id')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" name="amount" id="amount" class="form-input" value="{{ old('amount') }}" step="0.5" min="0" required>
                    @error('amount')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="unit" class="form-label">Unit</label>
                    <select name="unit" id="unit" class="form-select" required>
                        <option value="days" {{ old('unit') === 'days' ? 'selected' : '' }}>Days</option>
                        <option value="hours" {{ old('unit') === 'hours' ? 'selected' : '' }}>Hours</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="period" class="form-label">Period</label>
                <select name="period" id="period" class="form-select" required>
                    <option value="yearly" {{ old('period') === 'yearly' ? 'selected' : '' }}>Yearly</option>
                    <option value="monthly" {{ old('period') === 'monthly' ? 'selected' : '' }}>Monthly</option>
                </select>
            </div>

            <div class="form-group">
                <label for="accrual_rate" class="form-label">Monthly Accrual Rate (Optional)</label>
                <input type="number" name="accrual_rate" id="accrual_rate" class="form-input" value="{{ old('accrual_rate') }}" step="0.5" min="0">
                <small style="color: var(--text-muted);">Amount accrued per month</small>
            </div>

            <div class="form-group">
                <label class="form-checkbox">
                    <input type="checkbox" name="allow_rollover" id="allow_rollover" value="1" {{ old('allow_rollover') ? 'checked' : '' }} onchange="document.getElementById('max_rollover_group').style.display = this.checked ? 'block' : 'none'">
                    Allow rollover to next year
                </label>
            </div>

            <div class="form-group" id="max_rollover_group" style="display: {{ old('allow_rollover') ? 'block' : 'none' }};">
                <label for="max_rollover" class="form-label">Max Rollover Amount</label>
                <input type="number" name="max_rollover" id="max_rollover" class="form-input" value="{{ old('max_rollover') }}" step="0.5" min="0">
                <small style="color: var(--text-muted);">Leave empty for unlimited</small>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="{{ route('admin.pto-allowances.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
