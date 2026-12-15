<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FollowUpPlan extends Model
{
    protected $fillable = [
        'audit_finding_id',
        'root_cause',
        'action_plan',
        'pic_name',
        'due_date',
        'proof_type',
        'proof_file_path',
        'proof_external_url',
        'submitted_by',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'submitted_at' => 'datetime',
        ];
    }

    public function finding(): BelongsTo
    {
        return $this->belongsTo(AuditFinding::class, 'audit_finding_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
