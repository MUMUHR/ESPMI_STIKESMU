<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AuditAssessment extends Model
{
    protected $fillable = [
        'audit_schedule_id',
        'realization_id',
        'auditor_id',
        'desk_eval_notes',
        'visitation_notes',
        'audit_score',
        'achievement_status',
        'recommendation',
        'assessed_at',
    ];

    protected function casts(): array
    {
        return [
            'audit_score' => 'decimal:2',
            'assessed_at' => 'datetime',
        ];
    }

    public function auditSchedule(): BelongsTo
    {
        return $this->belongsTo(AuditSchedule::class);
    }

    public function realization(): BelongsTo
    {
        return $this->belongsTo(IndicatorRealization::class, 'realization_id');
    }

    public function auditor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auditor_id');
    }

    public function findings(): HasMany
    {
        return $this->hasMany(AuditFinding::class);
    }
}
