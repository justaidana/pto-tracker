<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PtoRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pto_type_id',
        'manager_id',
        'approved_by',
        'start_date',
        'end_date',
        'hours_requested',
        'status',
        'notes',
        'rejection_reason',
        'is_taken',
        'approved_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'hours_requested' => 'decimal:2',
        'is_taken' => 'boolean',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the user who submitted the request.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the PTO type.
     */
    public function ptoType(): BelongsTo
    {
        return $this->belongsTo(PtoType::class);
    }

    /**
     * Get the manager assigned to this request.
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Get the user who approved/rejected the request.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope to get pending requests.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get approved requests.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope to get requests by status.
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get taken PTO (approved and marked as taken).
     */
    public function scopeTaken($query)
    {
        return $query->where('status', 'approved')->where('is_taken', true);
    }

    /**
     * Scope to get requests for a specific year.
     */
    public function scopeForYear($query, int $year)
    {
        return $query->whereYear('start_date', $year);
    }

    /**
     * Check if request is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if request is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Mark the PTO as taken.
     */
    public function markAsTaken(): bool
    {
        if (!$this->isApproved()) {
            return false;
        }

        $this->is_taken = true;
        return $this->save();
    }

    /**
     * Calculate the number of days.
     */
    public function getDaysAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Check if request can be cancelled.
     */
    public function canBeCancelled(): bool
    {
        // Can only cancel pending requests
        return $this->isPending();
    }

    /**
     * Check if request can be marked as taken.
     */
    public function canBeMarkedAsTaken(): bool
    {
        // Must be approved and not already taken
        // and the start date should be in the past or today
        return $this->isApproved() 
            && !$this->is_taken 
            && $this->start_date->lte(now());
    }

    /**
     * Cancel the request.
     */
    public function cancel(): bool
    {
        if (!$this->canBeCancelled()) {
            return false;
        }

        $this->status = 'cancelled';
        return $this->save();
    }
}
