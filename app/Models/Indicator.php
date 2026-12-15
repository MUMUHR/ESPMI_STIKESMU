<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Indicator extends Model
{
    protected $fillable = [
        'standard_id',
        'code',
        'statement',
        'indicator_text',
        'target_value',
        'unit_measure',
        'measurement_type',
        'weight',
        'unit_scope',
        'source_indicator_id',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
        ];
    }

    public function standard(): BelongsTo
    {
        return $this->belongsTo(Standard::class);
    }

    public function units(): BelongsToMany
    {
        return $this->belongsToMany(Unit::class, 'indicator_unit');
    }

    public function realizations(): HasMany
    {
        return $this->hasMany(IndicatorRealization::class);
    }

    public function scopeForUnit(Builder $query, Unit $unit): Builder
    {
        return $query->where(function (Builder $q) use ($unit) {
            $q->where('unit_scope', 'all');

            if ($unit->type === 'prodi') {
                $q->orWhere('unit_scope', 'prodi_only');
            }

            $q->orWhere(function (Builder $specific) use ($unit) {
                $specific->where('unit_scope', 'specific')
                    ->whereHas('units', fn (Builder $u) => $u->where('units.id', $unit->id));
            });
        });
    }
}
