<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'organization_id',
        'employment_type_id',
        'invitation_token',
        'invitation_sent_at',
        'invitation_accepted_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'invitation_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'invitation_sent_at' => 'datetime',
            'invitation_accepted_at' => 'datetime',
        ];
    }

    // ==================== Relationships ====================

    /**
     * Get the organization this user belongs to.
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Get the employment type.
     */
    public function employmentType(): BelongsTo
    {
        return $this->belongsTo(EmploymentType::class);
    }

    /**
     * Get the user's PTO requests.
     */
    public function ptoRequests(): HasMany
    {
        return $this->hasMany(PtoRequest::class);
    }

    /**
     * Get manager relationships (as staff).
     */
    public function managerRelationships(): HasMany
    {
        return $this->hasMany(UserManager::class, 'user_id');
    }

    /**
     * Get supervisee relationships (as manager).
     */
    public function superviseeRelationships(): HasMany
    {
        return $this->hasMany(UserManager::class, 'manager_id');
    }

    /**
     * Get the current manager relationship.
     */
    public function currentManagerRelationship()
    {
        return $this->managerRelationships()->current()->first();
    }

    /**
     * Get the current manager.
     */
    public function getCurrentManager(): ?User
    {
        $relationship = $this->currentManagerRelationship();
        return $relationship ? $relationship->manager : null;
    }

    /**
     * Accessor for current manager (allows $user->current_manager).
     */
    public function getCurrentManagerAttribute(): ?User
    {
        return $this->getCurrentManager();
    }

    /**
     * Get current supervisees (staff who have selected this user as manager).
     */
    public function currentSupervisees()
    {
        return User::whereHas('managerRelationships', function ($query) {
            $query->where('manager_id', $this->id)->where('is_current', true);
        });
    }

    /**
     * Get PTO requests assigned to this manager.
     */
    public function assignedPtoRequests(): HasMany
    {
        return $this->hasMany(PtoRequest::class, 'manager_id');
    }

    /**
     * Get audit logs for this user.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    // ==================== Role Checks ====================

    /**
     * Check if user is superadmin.
     */
    public function isSuperadmin(): bool
    {
        return $this->role === 'superadmin';
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a manager.
     */
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    /**
     * Check if user is staff.
     */
    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    /**
     * Check if user can submit PTO (staff and managers can).
     */
    public function canSubmitPto(): bool
    {
        return $this->isStaff() || $this->isManager();
    }

    // ==================== Invitation Methods ====================

    /**
     * Generate invitation token.
     */
    public function generateInvitationToken(): string
    {
        $this->invitation_token = Str::random(64);
        $this->invitation_sent_at = now();
        $this->save();

        return $this->invitation_token;
    }

    /**
     * Check if invitation is valid.
     */
    public function hasValidInvitation(): bool
    {
        if (!$this->invitation_token) {
            return false;
        }

        // Invitation valid for 7 days
        if ($this->invitation_sent_at && $this->invitation_sent_at->addDays(7)->isPast()) {
            return false;
        }

        return $this->invitation_accepted_at === null;
    }

    /**
     * Accept invitation.
     */
    public function acceptInvitation(string $password): bool
    {
        if (!$this->hasValidInvitation()) {
            return false;
        }

        $this->password = $password;
        $this->invitation_accepted_at = now();
        $this->invitation_token = null;
        $this->email_verified_at = now();

        return $this->save();
    }

    // ==================== Manager Selection ====================

    /**
     * Select a manager.
     */
    public function selectManager(User $manager): UserManager
    {
        // Deactivate current manager relationship
        $this->managerRelationships()->current()->update(['is_current' => false]);

        // Create new relationship
        $relationship = UserManager::create([
            'user_id' => $this->id,
            'manager_id' => $manager->id,
            'is_current' => true,
        ]);

        // Log the change
        AuditLog::log('manager_changed', $this, null, [
            'new_manager_id' => $manager->id,
            'new_manager_name' => $manager->name,
        ]);

        return $relationship;
    }

    // ==================== PTO Balance Methods ====================

    /**
     * Get PTO allowances for this user's employment type.
     */
    public function getPtoAllowances()
    {
        if (!$this->employment_type_id) {
            return collect();
        }

        return PtoAllowance::where('employment_type_id', $this->employment_type_id)
            ->with('ptoType')
            ->get();
    }

    /**
     * Get used PTO hours for a specific type in a year.
     */
    public function getUsedPtoHours(int $ptoTypeId, ?int $year = null): float
    {
        $year = $year ?? now()->year;

        return $this->ptoRequests()
            ->where('pto_type_id', $ptoTypeId)
            ->where('status', 'approved')
            ->whereYear('start_date', $year)
            ->sum('hours_requested');
    }

    /**
     * Get remaining PTO balance for a specific type.
     */
    public function getRemainingPtoBalance(int $ptoTypeId, ?int $year = null): float
    {
        $year = $year ?? now()->year;

        $allowance = PtoAllowance::where('employment_type_id', $this->employment_type_id)
            ->where('pto_type_id', $ptoTypeId)
            ->first();

        if (!$allowance) {
            return 0;
        }

        $used = $this->getUsedPtoHours($ptoTypeId, $year);
        $total = $allowance->amount;

        // Add rollover from previous year if enabled
        if ($allowance->allow_rollover) {
            $previousYearRemaining = $allowance->amount - $this->getUsedPtoHours($ptoTypeId, $year - 1);
            $rollover = min($previousYearRemaining, $allowance->max_rollover ?? $previousYearRemaining);
            $total += max(0, $rollover);
        }

        return max(0, $total - $used);
    }

    /**
     * Get all PTO balances for this user.
     */
    public function getAllPtoBalances(?int $year = null): array
    {
        $year = $year ?? now()->year;
        $balances = [];

        foreach ($this->getPtoAllowances() as $allowance) {
            $used = $this->getUsedPtoHours($allowance->pto_type_id, $year);
            $remaining = $this->getRemainingPtoBalance($allowance->pto_type_id, $year);

            $balances[] = [
                'pto_type_id' => $allowance->pto_type_id,
                'pto_type_name' => $allowance->ptoType->name,
                'unit' => $allowance->unit,
                'total' => $allowance->amount,
                'used' => $used,
                'remaining' => $remaining,
                'allow_rollover' => $allowance->allow_rollover,
            ];
        }

        return $balances;
    }

    // ==================== Scopes ====================

    /**
     * Scope to get managers.
     */
    public function scopeManagers($query)
    {
        return $query->where('role', 'manager');
    }

    /**
     * Scope to get staff members.
     */
    public function scopeStaff($query)
    {
        return $query->where('role', 'staff');
    }

    /**
     * Scope to get active users (accepted invitation).
     */
    public function scopeActive($query)
    {
        return $query->whereNotNull('invitation_accepted_at');
    }

    /**
     * Scope to get pending invitations.
     */
    public function scopePendingInvitation($query)
    {
        return $query->whereNotNull('invitation_token')
            ->whereNull('invitation_accepted_at');
    }
}
