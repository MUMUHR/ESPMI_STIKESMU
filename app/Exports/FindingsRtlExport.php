<?php

namespace App\Exports;

use App\Models\AuditFinding;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FindingsRtlExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function __construct(
        private readonly int $periodId,
        private readonly ?int $unitId = null
    ) {}

    public function headings(): array
    {
        return [
            'Kode Temuan',
            'Unit / Prodi',
            'Kode Indikator',
            'Klasifikasi',
            'Uraian Ketidaksesuaian',
            'Rekomendasi Auditor',
            'Akar Masalah',
            'Rencana Perbaikan (RTL)',
            'PIC',
            'Batas Waktu',
            'Status',
        ];
    }

    public function collection(): Collection
    {
        return AuditFinding::with([
            'assessment.auditSchedule.unit',
            'assessment.realization.indicator',
            'followUpPlan',
        ])->whereHas('assessment.auditSchedule', function ($q) {
            $q->where('academic_period_id', $this->periodId)
                ->when($this->unitId, fn ($u) => $u->where('unit_id', $this->unitId));
        })->get()->map(fn (AuditFinding $f) => [
            $f->finding_code,
            $f->assessment?->auditSchedule?->unit?->name ?? '-',
            $f->assessment?->realization?->indicator?->code ?? '-',
            strtoupper($f->classification),
            $f->description,
            $f->recommendation,
            $f->followUpPlan?->root_cause ?? '-',
            $f->followUpPlan?->action_plan ?? '-',
            $f->followUpPlan?->pic_name ?? '-',
            $f->followUpPlan?->due_date?->format('Y-m-d') ?? '-',
            strtoupper($f->status),
        ]);
    }
}
