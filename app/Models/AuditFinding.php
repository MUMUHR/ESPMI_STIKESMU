<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AuditFinding extends Model
{
    protected $fillable = [
        'finding_code',
        'audit_assessment_id',
        'classification',
        'description',
        'recommendation',
        'status',
        'created_by',
        'verified_by',
        'verified_at',
        'verification_notes',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
        ];
    }

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(AuditAssessment::class, 'audit_assessment_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function followUpPlan(): HasOne
    {
        return $this->hasOne(FollowUpPlan::class);
    }
}
