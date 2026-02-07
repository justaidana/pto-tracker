<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PtoAllowance;
use App\Models\EmploymentType;
use App\Models\PtoType;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PtoAllowanceController extends Controller
{
    /**
     * Display PTO allowances by employment type.
     */
    public function index(Request $request)
    {
        $employmentTypes = EmploymentType::active()->with(['ptoAllowances.ptoType'])->get();
        $ptoTypes = PtoType::active()->get();

        return view('admin.pto-allowances.index', compact('employmentTypes', 'ptoTypes'));
    }

    /**
     * Show the form for creating a new PTO allowance.
     */
    public function create()
    {
        $employmentTypes = EmploymentType::active()->get();
        $ptoTypes = PtoType::active()->get();

        return view('admin.pto-allowances.create', compact('employmentTypes', 'ptoTypes'));
    }

    /**
     * Store a newly created PTO allowance.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employment_type_id' => ['required', 'exists:employment_types,id'],
            'pto_type_id' => ['required', 'exists:pto_types,id'],
            'unit' => ['required', Rule::in(['hours', 'days'])],
            'amount' => ['required', 'numeric', 'min:0'],
            'period' => ['required', Rule::in(['yearly', 'monthly'])],
            'accrual_rate' => ['nullable', 'numeric', 'min:0'],
            'allow_rollover' => ['boolean'],
            'max_rollover' => ['nullable', 'numeric', 'min:0'],
        ]);

        $validated['allow_rollover'] = $request->boolean('allow_rollover');

        // Check for duplicate
        $exists = PtoAllowance::where('employment_type_id', $validated['employment_type_id'])
            ->where('pto_type_id', $validated['pto_type_id'])
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->with('error', 'An allowance for this employment type and PTO type already exists.');
        }

        $allowance = PtoAllowance::create($validated);

        AuditLog::log('created', $allowance, null, $validated);

        return redirect()->route('admin.pto-allowances.index')
            ->with('success', 'PTO allowance created successfully.');
    }

    /**
     * Show the form for editing a PTO allowance.
     */
    public function edit(PtoAllowance $ptoAllowance)
    {
        $employmentTypes = EmploymentType::active()->get();
        $ptoTypes = PtoType::active()->get();

        return view('admin.pto-allowances.edit', compact('ptoAllowance', 'employmentTypes', 'ptoTypes'));
    }

    /**
     * Update a PTO allowance.
     */
    public function update(Request $request, PtoAllowance $ptoAllowance)
    {
        $validated = $request->validate([
            'unit' => ['required', Rule::in(['hours', 'days'])],
            'amount' => ['required', 'numeric', 'min:0'],
            'period' => ['required', Rule::in(['yearly', 'monthly'])],
            'accrual_rate' => ['nullable', 'numeric', 'min:0'],
            'allow_rollover' => ['boolean'],
            'max_rollover' => ['nullable', 'numeric', 'min:0'],
        ]);

        $validated['allow_rollover'] = $request->boolean('allow_rollover');

        $oldValues = $ptoAllowance->only(['unit', 'amount', 'period', 'accrual_rate', 'allow_rollover', 'max_rollover']);

        $ptoAllowance->update($validated);

        AuditLog::log('updated', $ptoAllowance, $oldValues, $validated);

        return redirect()->route('admin.pto-allowances.index')
            ->with('success', 'PTO allowance updated successfully.');
    }

    /**
     * Delete a PTO allowance.
     */
    public function destroy(PtoAllowance $ptoAllowance)
    {
        AuditLog::log('deleted', $ptoAllowance, $ptoAllowance->toArray(), null);

        $ptoAllowance->delete();

        return redirect()->route('admin.pto-allowances.index')
            ->with('success', 'PTO allowance deleted successfully.');
    }
}
