<?php

namespace App\Services;

use App\Models\AuditFinding;
use App\Models\Unit;

class FindingCodeGenerator
{
    public static function generate(Unit $unit, int $year): string
    {
        $prefix = sprintf('AMI-%d-%s-', $year, strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $unit->code)));

        $lastCode = AuditFinding::where('finding_code', 'like', $prefix.'%')
            ->orderByDesc('finding_code')
            ->value('finding_code');

        $nextNumber = 1;
        if ($lastCode) {
            $suffix = (int) substr($lastCode, strlen($prefix));
            $nextNumber = $suffix + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
