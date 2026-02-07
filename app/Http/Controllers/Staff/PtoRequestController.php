<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\PtoRequest;
use App\Models\PtoType;
use App\Models\AuditLog;
use App\Notifications\PtoRequestSubmittedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PtoRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = $user->ptoRequests()->with('ptoType', 'manager', 'approver');

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('year')) {
            $query->forYear($request->year);
        }

        $requests = $query->latest()->paginate(15);

        return view('staff.pto-requests.index', compact('requests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $ptoTypes = PtoType::active()->get();
        $ptoBalances = $user->getAllPtoBalances();
        $currentManager = $user->getCurrentManager();

        if (!$currentManager) {
            return redirect()->route('staff.manager-selection')
                ->with('error', 'Please select a manager before submitting PTO requests.');
        }

        return view('staff.pto-requests.create', compact('ptoTypes', 'ptoBalances', 'currentManager'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $currentManager = $user->getCurrentManager();

        if (!$currentManager) {
            return redirect()->route('staff.manager-selection')
                ->with('error', 'Please select a manager before submitting PTO requests.');
        }

        $validated = $request->validate([
            'pto_type_id' => ['required', 'exists:pto_types,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'amount_requested' => ['required', 'numeric', 'min:0.5'],
            'unit' => ['required', 'in:days,hours'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // Convert days to hours for storage (1 day = 8 hours)
        $hoursRequested = $validated['unit'] === 'days' 
            ? $validated['amount_requested'] * 8 
            : $validated['amount_requested'];

        // Check if user has enough balance
        $remaining = $user->getRemainingPtoBalance($validated['pto_type_id']);
        if ($hoursRequested > $remaining) {
            $remainingDisplay = $validated['unit'] === 'days' ? ($remaining / 8) . ' days' : $remaining . ' hours';
            return back()->withInput()
                ->with('error', "Insufficient PTO balance. You have {$remainingDisplay} remaining.");
        }

        $ptoRequest = PtoRequest::create([
            'user_id' => $user->id,
            'pto_type_id' => $validated['pto_type_id'],
            'manager_id' => $currentManager->id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'hours_requested' => $hoursRequested,
            'notes' => $validated['notes'],
            'status' => 'pending',
        ]);

        AuditLog::log('created', $ptoRequest, null, $ptoRequest->toArray());

        // Notify manager
        $currentManager->notify(new PtoRequestSubmittedNotification($ptoRequest));

        return redirect()->route('staff.pto-requests.index')
            ->with('success', 'PTO request submitted successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PtoRequest $ptoRequest)
    {
        $this->authorize('view', $ptoRequest);

        $ptoRequest->load('ptoType', 'manager', 'approver');

        $auditLogs = AuditLog::where('auditable_type', PtoRequest::class)
            ->where('auditable_id', $ptoRequest->id)
            ->latest()
            ->get();

        return view('staff.pto-requests.show', compact('ptoRequest', 'auditLogs'));
    }

    /**
     * Cancel a pending request.
     */
    public function cancel(PtoRequest $ptoRequest)
    {
        $this->authorize('cancel', $ptoRequest);

        if (!$ptoRequest->isPending()) {
            return back()->with('error', 'Only pending requests can be cancelled.');
        }

        $oldStatus = $ptoRequest->status;
        $ptoRequest->update(['status' => 'cancelled']);

        AuditLog::log('cancelled', $ptoRequest, ['status' => $oldStatus], ['status' => 'cancelled']);

        return back()->with('success', 'PTO request cancelled successfully.');
    }

    /**
     * Mark approved PTO as taken.
     */
    public function markAsTaken(PtoRequest $ptoRequest)
    {
        $this->authorize('markAsTaken', $ptoRequest);

        if (!$ptoRequest->isApproved()) {
            return back()->with('error', 'Only approved requests can be marked as taken.');
        }

        if ($ptoRequest->is_taken) {
            return back()->with('error', 'This PTO has already been marked as taken.');
        }

        $ptoRequest->markAsTaken();

        AuditLog::log('marked_as_taken', $ptoRequest, ['is_taken' => false], ['is_taken' => true]);

        return back()->with('success', 'PTO marked as taken successfully.');
    }
}
