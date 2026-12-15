<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpmiDocument extends Model
{
    protected $fillable = [
        'code',
        'title',
        'category',
        'version',
        'effective_year',
        'status',
        'storage_type',
        'file_path',
        'external_url',
        'description',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'effective_year' => 'integer',
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
