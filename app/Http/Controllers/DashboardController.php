<?php

namespace App\Http\Controllers;

use App\Models\AuditAssessment;
use App\Models\AuditFinding;
use App\Models\AuditSchedule;
use App\Models\Indicator;
use App\Models\IndicatorRealization;
use App\Models\Unit;
use App\Services\PeriodContext;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $period = PeriodContext::current();

        $unitsQuery = Unit::where('is_active', true)->orderBy('type')->orderBy('name');
        if ($user->isAuditee() && $user->unit_id) {
            $unitsQuery->where('id', $user->unit_id);
        } elseif ($user->isAuditor() && $period) {
            $assignedUnitIds = AuditSchedule::where('academic_period_id', $period->id)
                ->whereHas('auditors', fn ($q) => $q->where('users.id', $user->id))
                ->pluck('unit_id');
            $unitsQuery->whereIn('id', $assignedUnitIds);
        }
        $units = $unitsQuery->get();

        $totalIndicators = 0;
        $filledEvidences = 0;
        $totalExpectedPairs = 0;
        $statusCounts = [
            'melampaui' => 0,
            'tercapai' => 0,
            'belum_tercapai' => 0,
            'belum_dinilai' => 0,
        ];
        $findingCounts = [
            'open' => 0,
            'in_progress' => 0,
            'closed' => 0,
            'mayor' => 0,
            'minor' => 0,
            'observasi' => 0,
        ];
        $unitSummaries = [];

        if ($period) {
            $periodIndicators = Indicator::whereHas('standard', fn ($q) => $q->where('academic_period_id', $period->id))
                ->with('units:id')
                ->get();

            $totalIndicators = $periodIndicators->count();

            $realizations = IndicatorRealization::with(['evidences:id,realization_id', 'assessment'])
                ->where('academic_period_id', $period->id)
                ->whereIn('unit_id', $units->pluck('id'))
                ->get()
                ->groupBy('unit_id');

            foreach ($units as $unit) {
                $applicable = $periodIndicators->filter(function (Indicator $ind) use ($unit) {
                    if ($ind->unit_scope === 'all') {
                        return true;
                    }
                    if ($ind->unit_scope === 'prodi_only') {
                        return $unit->type === 'prodi';
                    }

                    return $ind->units->contains('id', $unit->id);
                });

                $applicableCount = $applicable->count();
                $totalExpectedPairs += $applicableCount;

                $unitReals = ($realizations->get($unit->id) ?? collect())->keyBy('indicator_id');
                $unitWithEvidence = 0;
                $unitAchieved = 0;

                foreach ($applicable as $ind) {
                    $real = $unitReals->get($ind->id);
                    if ($real && $real->evidences->isNotEmpty()) {
                        $unitWithEvidence++;
                        $filledEvidences++;
                    }
                    $status = $real?->assessment?->achievement_status;
                    if ($status && isset($statusCounts[$status])) {
                        $statusCounts[$status]++;
                        if (in_array($status, ['tercapai', 'melampaui'], true)) {
                            $unitAchieved++;
                        }
                    } else {
                        $statusCounts['belum_dinilai']++;
                    }
                }

                $achievementPct = $applicableCount > 0 ? round(($unitAchieved / $applicableCount) * 100, 1) : 0;
                $evidencePct = $applicableCount > 0 ? round(($unitWithEvidence / $applicableCount) * 100, 1) : 0;

                $unitSummaries[] = [
                    'unit' => $unit,
                    'applicable' => $applicableCount,
                    'evidences' => $unitWithEvidence,
                    'evidence_pct' => $evidencePct,
                    'achieved' => $unitAchieved,
                    'achievement_pct' => $achievementPct,
                ];
            }

            $findings = AuditFinding::whereHas('assessment.auditSchedule', function ($q) use ($period, $units) {
                $q->where('academic_period_id', $period->id)
                    ->whereIn('unit_id', $units->pluck('id'));
            })->get();

            foreach ($findings as $f) {
                if (isset($findingCounts[$f->status])) {
                    $findingCounts[$f->status]++;
                }
                if (isset($findingCounts[$f->classification])) {
                    $findingCounts[$f->classification]++;
                }
            }
        }

        $assessedTotal = $statusCounts['melampaui'] + $statusCounts['tercapai'] + $statusCounts['belum_tercapai'];
        $overallAchievementPct = $totalExpectedPairs > 0
            ? round((($statusCounts['melampaui'] + $statusCounts['tercapai']) / $totalExpectedPairs) * 100, 1)
            : 0;
        $overallEvidencePct = $totalExpectedPairs > 0
            ? round(($filledEvidences / $totalExpectedPairs) * 100, 1)
            : 0;

        $activeSchedules = $period
            ? AuditSchedule::with(['unit', 'auditors'])
                ->where('academic_period_id', $period->id)
                ->whereIn('unit_id', $units->pluck('id'))
                ->orderBy('audit_start_date')
                ->limit(6)
                ->get()
            : collect();

        return view('dashboard.index', compact(
            'period',
            'totalIndicators',
            'overallAchievementPct',
            'overallEvidencePct',
            'statusCounts',
            'findingCounts',
            'unitSummaries',
            'activeSchedules',
            'assessedTotal'
        ));
    }
}
