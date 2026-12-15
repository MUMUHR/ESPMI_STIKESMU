<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    protected $fillable = [
        'code',
        'name',
        'type',
        'level',
        'head_name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function indicators(): BelongsToMany
    {
        return $this->belongsToMany(Indicator::class, 'indicator_unit');
    }

    public function realizations(): HasMany
    {
        return $this->hasMany(IndicatorRealization::class);
    }

    public function auditSchedules(): HasMany
    {
        return $this->hasMany(AuditSchedule::class);
    }
}
