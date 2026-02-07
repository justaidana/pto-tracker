<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\PtoRequest;
use App\Models\AuditLog;
use App\Notifications\PtoRequestApprovedNotification;
use App\Notifications\PtoRequestRejectedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PtoApprovalController extends Controller
{
    /**
     * Display a listing of pending requests.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = PtoRequest::where('manager_id', $user->id)
            ->with(['user', 'ptoType']);

        $status = $request->get('status', 'pending');
        if ($status !== 'all') {
            $query->byStatus($status);
        }

        $requests = $query->latest()->paginate(15);

        $pendingCount = PtoRequest::where('manager_id', $user->id)
            ->pending()
            ->count();

        return view('manager.approvals.index', compact('requests', 'pendingCount', 'status'));
    }

    /**
     * Display the specified request.
     */
    public function show(PtoRequest $ptoRequest)
    {
        $user = Auth::user();

        // Verify this request is assigned to the current manager
        if ($ptoRequest->manager_id !== $user->id) {
            abort(403, 'This request is not assigned to you.');
        }

        $ptoRequest->load('user.employmentType', 'ptoType');

        // Get the requestor's PTO balance for this specific type
        $requestorBalances = $ptoRequest->user->getAllPtoBalances();
        $ptoBalance = collect($requestorBalances)->firstWhere('pto_type_id', $ptoRequest->pto_type_id);

        // Get audit history
        $auditLogs = AuditLog::where('auditable_type', PtoRequest::class)
            ->where('auditable_id', $ptoRequest->id)
            ->latest()
            ->get();

        return view('manager.approvals.show', compact('ptoRequest', 'ptoBalance', 'auditLogs'));
    }

    /**
     * Approve a PTO request.
     */
    public function approve(PtoRequest $ptoRequest)
    {
        $user = Auth::user();

        // Verify this request is assigned to the current manager
        if ($ptoRequest->manager_id !== $user->id) {
            abort(403, 'This request is not assigned to you.');
        }

        if (!$ptoRequest->isPending()) {
            return back()->with('error', 'Only pending requests can be approved.');
        }

        $oldValues = $ptoRequest->only(['status', 'approved_by', 'approved_at']);

        $ptoRequest->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        AuditLog::log('approved', $ptoRequest, $oldValues, [
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now()->toDateTimeString(),
        ]);

        // Notify the requestor
        $ptoRequest->user->notify(new PtoRequestApprovedNotification($ptoRequest));

        return redirect()->route('manager.approvals.index')
            ->with('success', 'PTO request approved successfully.');
    }

    /**
     * Show rejection form.
     */
    public function rejectForm(PtoRequest $ptoRequest)
    {
        $user = Auth::user();

        // Verify this request is assigned to the current manager
        if ($ptoRequest->manager_id !== $user->id) {
            abort(403, 'This request is not assigned to you.');
        }

        if (!$ptoRequest->isPending()) {
            return back()->with('error', 'Only pending requests can be rejected.');
        }

        $ptoRequest->load('user', 'ptoType');

        return view('manager.approvals.reject', compact('ptoRequest'));
    }

    /**
     * Reject a PTO request.
     */
    public function reject(Request $request, PtoRequest $ptoRequest)
    {
        $user = Auth::user();

        // Verify this request is assigned to the current manager
        if ($ptoRequest->manager_id !== $user->id) {
            abort(403, 'This request is not assigned to you.');
        }

        if (!$ptoRequest->isPending()) {
            return back()->with('error', 'Only pending requests can be rejected.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $oldValues = $ptoRequest->only(['status', 'approved_by', 'approved_at', 'rejection_reason']);

        $ptoRequest->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
            'approved_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        AuditLog::log('rejected', $ptoRequest, $oldValues, [
            'status' => 'rejected',
            'approved_by' => $user->id,
            'approved_at' => now()->toDateTimeString(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        // Notify the requestor
        $ptoRequest->user->notify(new PtoRequestRejectedNotification($ptoRequest));

        return redirect()->route('manager.approvals.index')
            ->with('success', 'PTO request rejected.');
    }
}
