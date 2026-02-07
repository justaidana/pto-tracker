<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'domain',
        'logo',
        'settings',
        'status',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    // ==================== Relationships ====================

    /**
     * Get all users in this organization.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all employment types in this organization.
     */
    public function employmentTypes(): HasMany
    {
        return $this->hasMany(EmploymentType::class);
    }

    /**
     * Get all PTO types in this organization.
     */
    public function ptoTypes(): HasMany
    {
        return $this->hasMany(PtoType::class);
    }

    /**
     * Get all PTO allowances in this organization.
     */
    public function ptoAllowances(): HasMany
    {
        return $this->hasMany(PtoAllowance::class);
    }

    /**
     * Get all PTO requests in this organization.
     */
    public function ptoRequests(): HasMany
    {
        return $this->hasMany(PtoRequest::class);
    }

    // ==================== Status Checks ====================

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    // ==================== Boot ====================

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($organization) {
            if (empty($organization->slug)) {
                $organization->slug = Str::slug($organization->name);
            }
            if (empty($organization->domain)) {
                $organization->domain = Str::slug($organization->name);
            }
        });
    }

    // ==================== Scopes ====================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ==================== Helpers ====================

    /**
     * Get the admin users for this organization.
     */
    public function admins()
    {
        return $this->users()->where('role', 'admin');
    }

    /**
     * Get the full subdomain URL.
     */
    public function getSubdomainUrl(): string
    {
        $baseHost = config('app.url');
        // Extract base domain from URL
        $parsed = parse_url($baseHost);
        $host = $parsed['host'] ?? 'localhost';
        $scheme = $parsed['scheme'] ?? 'http';
        $port = isset($parsed['port']) ? ':' . $parsed['port'] : '';
        
        return "{$scheme}://{$this->domain}.{$host}{$port}";
    }
}
