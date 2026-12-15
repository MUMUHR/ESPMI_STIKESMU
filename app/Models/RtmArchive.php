<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RtmArchive extends Model
{
    protected $fillable = [
        'academic_period_id',
        'title',
        'meeting_date',
        'chairperson',
        'attendees',
        'ami_summary',
        'strategic_decisions',
        'improvement_plan',
        'minutes_file_path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'meeting_date' => 'date',
        ];
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
