<?php

namespace App\Exports;

use App\Models\IndicatorRealization;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AchievementRecapExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function __construct(
        private readonly int $periodId,
        private readonly ?int $unitId = null
    ) {}

    public function headings(): array
    {
        return [
            'Rumpun Standar',
            'Kode Standar',
            'Kode Indikator',
            'Indikator Kinerja',
            'Target',
            'Unit / Prodi',
            'Realisasi',
            'Jumlah Eviden',
            'Evaluasi Diri',
            'Status Audit',
            'Skor Audit',
        ];
    }

    public function collection(): Collection
    {
        return IndicatorRealization::with(['indicator.standard.category', 'unit', 'assessment'])
            ->withCount('evidences')
            ->where('academic_period_id', $this->periodId)
            ->when($this->unitId, fn ($q) => $q->where('unit_id', $this->unitId))
            ->get()
            ->map(fn (IndicatorRealization $r) => [
                $r->indicator?->standard?->category?->name ?? '-',
                $r->indicator?->standard?->code ?? '-',
                $r->indicator?->code ?? '-',
                $r->indicator?->indicator_text ?? '-',
                $r->indicator?->target_value ?? '-',
                $r->unit?->name ?? '-',
                $r->realization_value ?? '-',
                $r->evidences_count,
                $r->self_eval_status ?? '-',
                $r->assessment?->achievement_status ?? 'belum_dinilai',
                $r->assessment?->audit_score ?? '-',
            ]);
    }
}
