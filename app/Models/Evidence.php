<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evidence extends Model
{
    protected $table = 'evidences';

    protected $fillable = [
        'realization_id',
        'title',
        'evidence_type',
        'file_path',
        'file_name',
        'file_size',
        'mime_type',
        'external_url',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
        ];
    }

    public function realization(): BelongsTo
    {
        return $this->belongsTo(IndicatorRealization::class, 'realization_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
