<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PtoType;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class PtoTypeController extends Controller
{
    /**
     * Display a listing of PTO types.
     */
    public function index()
    {
        $ptoTypes = PtoType::withCount('ptoAllowances')
            ->orderBy('is_system', 'desc')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.pto-types.index', compact('ptoTypes'));
    }

    /**
     * Show the form for creating a new PTO type.
     */
    public function create()
    {
        return view('admin.pto-types.create');
    }

    /**
     * Store a newly created PTO type.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:pto_types'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_system'] = false; // Custom types are not system types

        $type = PtoType::create($validated);

        AuditLog::log('created', $type, null, $validated);

        return redirect()->route('admin.pto-types.index')
            ->with('success', 'PTO type created successfully.');
    }

    /**
     * Show the form for editing a PTO type.
     */
    public function edit(PtoType $ptoType)
    {
        return view('admin.pto-types.edit', compact('ptoType'));
    }

    /**
     * Update a PTO type.
     */
    public function update(Request $request, PtoType $ptoType)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:pto_types,name,' . $ptoType->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $oldValues = $ptoType->only(['name', 'description', 'is_active']);

        $ptoType->update($validated);

        AuditLog::log('updated', $ptoType, $oldValues, $validated);

        return redirect()->route('admin.pto-types.index')
            ->with('success', 'PTO type updated successfully.');
    }

    /**
     * Delete a PTO type.
     */
    public function destroy(PtoType $ptoType)
    {
        if ($ptoType->is_system) {
            return back()->with('error', 'Cannot delete system PTO types.');
        }

        if ($ptoType->ptoAllowances()->exists()) {
            return back()->with('error', 'Cannot delete PTO type with existing allowances.');
        }

        AuditLog::log('deleted', $ptoType, $ptoType->toArray(), null);

        $ptoType->delete();

        return redirect()->route('admin.pto-types.index')
            ->with('success', 'PTO type deleted successfully.');
    }
}
