<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'unit_id',
        'name',
        'email',
        'nidn_nip',
        'password',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function assignedAuditSchedules(): BelongsToMany
    {
        return $this->belongsToMany(AuditSchedule::class, 'audit_schedule_auditors', 'auditor_id', 'audit_schedule_id')
            ->withPivot('role_in_team')
            ->withTimestamps();
    }

    public function uploadedDocuments(): HasMany
    {
        return $this->hasMany(SpmiDocument::class, 'uploaded_by');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function hasRole(string|array $roles): bool
    {
        $roleName = $this->role?->name;

        if (! $roleName) {
            return false;
        }

        return is_array($roles)
            ? in_array($roleName, $roles, true)
            : $roleName === $roles;
    }

    public function isAdminLpm(): bool
    {
        return $this->hasRole(Role::ADMIN_LPM);
    }

    public function isPimpinan(): bool
    {
        return $this->hasRole(Role::PIMPINAN);
    }

    public function isAuditor(): bool
    {
        return $this->hasRole(Role::AUDITOR);
    }

    public function isAuditee(): bool
    {
        return $this->hasRole(Role::AUDITEE);
    }
}
