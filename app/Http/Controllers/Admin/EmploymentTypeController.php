<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmploymentType;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class EmploymentTypeController extends Controller
{
    /**
     * Display a listing of employment types.
     */
    public function index()
    {
        $employmentTypes = EmploymentType::withCount('users')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.employment-types.index', compact('employmentTypes'));
    }

    /**
     * Show the form for creating a new employment type.
     */
    public function create()
    {
        return view('admin.employment-types.create');
    }

    /**
     * Store a newly created employment type.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:employment_types'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $type = EmploymentType::create($validated);

        AuditLog::log('created', $type, null, $validated);

        return redirect()->route('admin.employment-types.index')
            ->with('success', 'Employment type created successfully.');
    }

    /**
     * Show the form for editing an employment type.
     */
    public function edit(EmploymentType $employmentType)
    {
        return view('admin.employment-types.edit', compact('employmentType'));
    }

    /**
     * Update an employment type.
     */
    public function update(Request $request, EmploymentType $employmentType)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:employment_types,name,' . $employmentType->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $oldValues = $employmentType->only(['name', 'description', 'is_active']);

        $employmentType->update($validated);

        AuditLog::log('updated', $employmentType, $oldValues, $validated);

        return redirect()->route('admin.employment-types.index')
            ->with('success', 'Employment type updated successfully.');
    }

    /**
     * Delete an employment type.
     */
    public function destroy(EmploymentType $employmentType)
    {
        if ($employmentType->users()->exists()) {
            return back()->with('error', 'Cannot delete employment type with assigned users.');
        }

        AuditLog::log('deleted', $employmentType, $employmentType->toArray(), null);

        $employmentType->delete();

        return redirect()->route('admin.employment-types.index')
            ->with('success', 'Employment type deleted successfully.');
    }
}
