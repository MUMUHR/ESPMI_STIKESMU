<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AuditSchedule extends Model
{
    protected $fillable = [
        'academic_period_id',
        'unit_id',
        'audit_start_date',
        'audit_end_date',
        'method',
        'location',
        'status',
        'finalized_at',
        'finalized_by',
        'summary_notes',
    ];

    protected function casts(): array
    {
        return [
            'audit_start_date' => 'date',
            'audit_end_date' => 'date',
            'finalized_at' => 'datetime',
        ];
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function auditors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'audit_schedule_auditors', 'audit_schedule_id', 'auditor_id')
            ->withPivot('role_in_team')
            ->withTimestamps();
    }

    public function finalizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'finalized_by');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(AuditAssessment::class);
    }

    public function hasAuditor(User $user): bool
    {
        return $this->auditors()->where('users.id', $user->id)->exists();
    }
}
