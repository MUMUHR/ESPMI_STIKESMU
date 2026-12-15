<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StandardCategory extends Model
{
    protected $fillable = [
        'code',
        'name',
        'group_type',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function standards(): HasMany
    {
        return $this->hasMany(Standard::class, 'category_id');
    }
}
