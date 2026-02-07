<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PtoAllowance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employment_type_id',
        'pto_type_id',
        'organization_id',
        'unit',
        'amount',
        'period',
        'accrual_rate',
        'allow_rollover',
        'max_rollover',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'accrual_rate' => 'decimal:2',
        'max_rollover' => 'decimal:2',
        'allow_rollover' => 'boolean',
    ];

    /**
     * Get the employment type.
     */
    public function employmentType(): BelongsTo
    {
        return $this->belongsTo(EmploymentType::class);
    }

    /**
     * Get the PTO type.
     */
    public function ptoType(): BelongsTo
    {
        return $this->belongsTo(PtoType::class);
    }

    /**
     * Get the formatted allowance amount with unit.
     */
    public function getFormattedAmountAttribute(): string
    {
        return $this->amount . ' ' . $this->unit;
    }
}
