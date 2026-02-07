@extends('layouts.app')

@section('title', 'PTO Allowances')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 class="page-title">PTO Allowances</h1>
            <p class="page-subtitle">Configure allowances per employment type</p>
        </div>
        <a href="{{ route('admin.pto-allowances.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
            Add Allowance
        </a>
    </div>

    @foreach($employmentTypes as $empType)
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">{{ $empType->name }}</h2>
            </div>
            @if($empType->ptoAllowances->count() > 0)
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>PTO Type</th>
                                <th>Amount</th>
                                <th>Period</th>
                                <th>Rollover</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($empType->ptoAllowances as $allowance)
                                <tr>
                                    <td style="font-weight: 500;">{{ $allowance->ptoType->name }}</td>
                                    <td>{{ $allowance->amount }} {{ $allowance->unit }}</td>
                                    <td>{{ ucfirst($allowance->period) }}</td>
                                    <td>
                                        @if($allowance->allow_rollover)
                                            <span class="badge badge-success">Yes (max {{ $allowance->max_rollover ?? '∞' }})</span>
                                        @else
                                            <span class="badge badge-secondary">No</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="row-actions">
                                            <a href="{{ route('admin.pto-allowances.edit', $allowance) }}" class="btn btn-secondary btn-sm">Edit</a>
                                            <form action="{{ route('admin.pto-allowances.destroy', $allowance) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p style="color: var(--text-muted); padding: 1rem;">No allowances configured for this employment type.</p>
            @endif
        </div>
    @endforeach

    @if($employmentTypes->count() === 0)
        <div class="card">
            <div class="empty-state">
                <p>No employment types configured</p>
                <a href="{{ route('admin.employment-types.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Create Employment Type First</a>
            </div>
        </div>
    @endif
@endsection
