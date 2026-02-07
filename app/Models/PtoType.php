<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PtoType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'organization_id',
        'is_system',
        'is_active',
    ];

    protected $casts = [
        'is_system' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the organization this PTO type belongs to.
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Get PTO allowances for this type.
     */
    public function ptoAllowances(): HasMany
    {
        return $this->hasMany(PtoAllowance::class);
    }

    /**
     * Get PTO requests for this type.
     */
    public function ptoRequests(): HasMany
    {
        return $this->hasMany(PtoRequest::class);
    }

    /**
     * Scope to get only active PTO types.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get only system PTO types.
     */
    public function scopeSystem($query)
    {
        return $query->where('is_system', true);
    }

    /**
     * Scope to get only custom PTO types.
     */
    public function scopeCustom($query)
    {
        return $query->where('is_system', false);
    }
}
