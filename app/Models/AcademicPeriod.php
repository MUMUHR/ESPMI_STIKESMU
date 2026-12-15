<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicPeriod extends Model
{
    public const STAGE_DRAFT = 'draft';
    public const STAGE_PELAKSANAAN = 'pelaksanaan';
    public const STAGE_EVALUASI = 'evaluasi';
    public const STAGE_PENGENDALIAN = 'pengendalian';
    public const STAGE_SELESAI = 'selesai';

    protected $fillable = [
        'code',
        'name',
        'start_date',
        'end_date',
        'cycle_stage',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function standards(): HasMany
    {
        return $this->hasMany(Standard::class);
    }

    public function realizations(): HasMany
    {
        return $this->hasMany(IndicatorRealization::class);
    }

    public function auditSchedules(): HasMany
    {
        return $this->hasMany(AuditSchedule::class);
    }

    public function rtmArchives(): HasMany
    {
        return $this->hasMany(RtmArchive::class);
    }

    public function isLocked(): bool
    {
        return $this->cycle_stage === self::STAGE_SELESAI;
    }
}
