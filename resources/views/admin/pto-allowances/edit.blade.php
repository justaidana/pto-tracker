@extends('layouts.app')

@section('title', 'Edit PTO Allowance')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Edit PTO Allowance</h1>
        <p class="page-subtitle">{{ $ptoAllowance->employmentType->name }} - {{ $ptoAllowance->ptoType->name }}</p>
    </div>

    <div class="card" style="max-width: 600px;">
        <form method="POST" action="{{ route('admin.pto-allowances.update', $ptoAllowance) }}">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" name="amount" id="amount" class="form-input" value="{{ old('amount', $ptoAllowance->amount) }}" step="0.5" min="0" required>
                </div>

                <div class="form-group">
                    <label for="unit" class="form-label">Unit</label>
                    <select name="unit" id="unit" class="form-select" required>
                        <option value="days" {{ old('unit', $ptoAllowance->unit) === 'days' ? 'selected' : '' }}>Days</option>
                        <option value="hours" {{ old('unit', $ptoAllowance->unit) === 'hours' ? 'selected' : '' }}>Hours</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="period" class="form-label">Period</label>
                <select name="period" id="period" class="form-select" required>
                    <option value="yearly" {{ old('period', $ptoAllowance->period) === 'yearly' ? 'selected' : '' }}>Yearly</option>
                    <option value="monthly" {{ old('period', $ptoAllowance->period) === 'monthly' ? 'selected' : '' }}>Monthly</option>
                </select>
            </div>

            <div class="form-group">
                <label for="accrual_rate" class="form-label">Monthly Accrual Rate</label>
                <input type="number" name="accrual_rate" id="accrual_rate" class="form-input" value="{{ old('accrual_rate', $ptoAllowance->accrual_rate) }}" step="0.5" min="0">
            </div>

            <div class="form-group">
                <label class="form-checkbox">
                    <input type="checkbox" name="allow_rollover" id="allow_rollover" value="1" {{ old('allow_rollover', $ptoAllowance->allow_rollover) ? 'checked' : '' }} onchange="document.getElementById('max_rollover_group').style.display = this.checked ? 'block' : 'none'">
                    Allow rollover
                </label>
            </div>

            <div class="form-group" id="max_rollover_group" style="display: {{ old('allow_rollover', $ptoAllowance->allow_rollover) ? 'block' : 'none' }};">
                <label for="max_rollover" class="form-label">Max Rollover Amount</label>
                <input type="number" name="max_rollover" id="max_rollover" class="form-input" value="{{ old('max_rollover', $ptoAllowance->max_rollover) }}" step="0.5" min="0">
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.pto-allowances.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
