<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public const ADMIN_LPM = 'admin_lpm';
    public const PIMPINAN = 'pimpinan';
    public const AUDITOR = 'auditor';
    public const AUDITEE = 'auditee';

    protected $fillable = [
        'name',
        'display_name',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
