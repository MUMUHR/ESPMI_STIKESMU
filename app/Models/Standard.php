<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Standard extends Model
{
    protected $fillable = [
        'academic_period_id',
        'category_id',
        'code',
        'name',
        'description',
        'source_standard_id',
    ];

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(StandardCategory::class, 'category_id');
    }

    public function indicators(): HasMany
    {
        return $this->hasMany(Indicator::class);
    }

    public function sourceStandard(): BelongsTo
    {
        return $this->belongsTo(self::class, 'source_standard_id');
    }
}
