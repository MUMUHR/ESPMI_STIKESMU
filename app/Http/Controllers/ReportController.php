<?php

namespace App\Http\Controllers;

use App\Exports\AchievementRecapExport;
use App\Exports\FindingsRtlExport;
use App\Models\AuditFinding;
use App\Models\AuditSchedule;
use App\Models\IndicatorRealization;
use App\Models\Unit;
use App\Services\PeriodContext;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $period = PeriodContext::current();

        $units = $user->isAuditee() && $user->unit_id
            ? Unit::whereKey($user->unit_id)->get()
            : Unit::where('is_active', true)->orderBy('type')->orderBy('name')->get();

        $selectedUnitId = $user->isAuditee() ? $user->unit_id : ($request->filled('unit_id') ? $request->integer('unit_id') : null);

        $realizations = collect();
        $schedules = collect();

        if ($period) {
            $realizations = IndicatorRealization::with(['indicator.standard', 'unit', 'assessment'])
                ->withCount('evidences')
                ->where('academic_period_id', $period->id)
                ->when($selectedUnitId, fn ($q) => $q->where('unit_id', $selectedUnitId))
                ->orderBy('unit_id')
                ->get();

            $schedules = AuditSchedule::with(['unit', 'auditors'])
                ->where('academic_period_id', $period->id)
                ->when($selectedUnitId, fn ($q) => $q->where('unit_id', $selectedUnitId))
                ->get();
        }

        return view('reports.index', compact('period', 'units', 'selectedUnitId', 'realizations', 'schedules'));
    }

    public function pdfAchievement(Request $request): Response
    {
        $period = PeriodContext::current();
        $unitId = $request->user()->isAuditee() ? $request->user()->unit_id : ($request->filled('unit_id') ? $request->integer('unit_id') : null);
        $unit = $unitId ? Unit::find($unitId) : null;

        $realizations = $period
            ? IndicatorRealization::with(['indicator.standard.category', 'unit', 'assessment'])
                ->withCount('evidences')
                ->where('academic_period_id', $period->id)
                ->when($unitId, fn ($q) => $q->where('unit_id', $unitId))
                ->get()
            : collect();

        $pdf = Pdf::loadView('reports.pdf.achievement_recap', compact('period', 'unit', 'realizations'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Rekap_Capaian_SPMI_'.($period?->code ?? 'Periode').'.pdf');
    }

    public function pdfFindings(Request $request): Response
    {
        $period = PeriodContext::current();
        $unitId = $request->user()->isAuditee() ? $request->user()->unit_id : ($request->filled('unit_id') ? $request->integer('unit_id') : null);
        $unit = $unitId ? Unit::find($unitId) : null;

        $findings = $period
            ? AuditFinding::with(['assessment.auditSchedule.unit', 'assessment.realization.indicator', 'followUpPlan'])
                ->whereHas('assessment.auditSchedule', function ($q) use ($period, $unitId) {
                    $q->where('academic_period_id', $period->id)
                        ->when($unitId, fn ($u) => $u->where('unit_id', $unitId));
                })->get()
            : collect();

        $pdf = Pdf::loadView('reports.pdf.findings_rtl', compact('period', 'unit', 'findings'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Daftar_Temuan_RTL_'.($period?->code ?? 'Periode').'.pdf');
    }

    public function pdfBeritaAcara(AuditSchedule $schedule): Response
    {
        $schedule->load(['academicPeriod', 'unit', 'auditors', 'assessments.realization.indicator', 'assessments.findings']);

        $pdf = Pdf::loadView('reports.pdf.berita_acara', compact('schedule'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Berita_Acara_AMI_'.$schedule->unit->code.'.pdf');
    }

    public function excelAchievement(Request $request): BinaryFileResponse
    {
        $period = PeriodContext::current();
        abort_if(! $period, 404, 'Periode aktif belum ditetapkan.');

        $unitId = $request->user()->isAuditee() ? $request->user()->unit_id : ($request->filled('unit_id') ? $request->integer('unit_id') : null);

        return Excel::download(
            new AchievementRecapExport($period->id, $unitId),
            'Rekap_Capaian_SPMI_'.str_replace('/', '-', $period->code).'.xlsx'
        );
    }

    public function excelFindings(Request $request): BinaryFileResponse
    {
        $period = PeriodContext::current();
        abort_if(! $period, 404, 'Periode aktif belum ditetapkan.');

        $unitId = $request->user()->isAuditee() ? $request->user()->unit_id : ($request->filled('unit_id') ? $request->integer('unit_id') : null);

        return Excel::download(
            new FindingsRtlExport($period->id, $unitId),
            'Rekap_Temuan_RTL_'.str_replace('/', '-', $period->code).'.xlsx'
        );
    }
}
