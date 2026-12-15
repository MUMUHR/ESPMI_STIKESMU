<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class IndicatorRealization extends Model
{
    protected $fillable = [
        'academic_period_id',
        'indicator_id',
        'unit_id',
        'realization_value',
        'narrative',
        'submission_status',
        'self_eval_status',
        'self_eval_score',
        'self_eval_notes',
        'self_eval_submitted_at',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'self_eval_score' => 'decimal:2',
            'self_eval_submitted_at' => 'datetime',
        ];
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class);
    }

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(Indicator::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function evidences(): HasMany
    {
        return $this->hasMany(Evidence::class, 'realization_id');
    }

    public function assessment(): HasOne
    {
        return $this->hasOne(AuditAssessment::class, 'realization_id');
    }
}
