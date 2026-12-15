<?php

namespace App\Http\Controllers;

use App\Models\AuditAssessment;
use App\Models\AuditSchedule;
use App\Models\Indicator;
use App\Models\IndicatorRealization;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\PeriodContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AmiController extends Controller
{
    public function schedules(Request $request): View
    {
        $user = $request->user();
        $period = PeriodContext::current();

        $schedules = collect();
        if ($period) {
            $query = AuditSchedule::with(['unit', 'auditors'])
                ->where('academic_period_id', $period->id)
                ->orderBy('audit_start_date');

            if ($user->isAuditee() && $user->unit_id) {
                $query->where('unit_id', $user->unit_id);
            } elseif ($user->isAuditor()) {
                $query->whereHas('auditors', fn ($q) => $q->where('users.id', $user->id));
            }

            $schedules = $query->get();
        }

        $units = Unit::where('is_active', true)->orderBy('type')->orderBy('name')->get();
        $auditors = User::where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('name', Role::AUDITOR))
            ->orderBy('name')
            ->get();

        return view('evaluasi_ami.schedules', compact('period', 'schedules', 'units', 'auditors'));
    }

    public function storeSchedule(Request $request): RedirectResponse
    {
        $period = PeriodContext::current();
        if (! $period) {
            return back()->with('error', 'Periode akademik aktif belum ditetapkan.');
        }

        $validated = $request->validate([
            'unit_id' => ['required', 'exists:units,id'],
            'audit_start_date' => ['required', 'date'],
            'audit_end_date' => ['required', 'date', 'after_or_equal:audit_start_date'],
            'method' => ['required', 'in:luring,daring,hybrid'],
            'location' => ['nullable', 'string', 'max:150'],
            'lead_auditor_id' => ['required', 'exists:users,id'],
            'member_auditor_ids' => ['nullable', 'array'],
            'member_auditor_ids.*' => ['exists:users,id'],
        ]);

        $schedule = AuditSchedule::updateOrCreate(
            [
                'academic_period_id' => $period->id,
                'unit_id' => $validated['unit_id'],
            ],
            [
                'audit_start_date' => $validated['audit_start_date'],
                'audit_end_date' => $validated['audit_end_date'],
                'method' => $validated['method'],
                'location' => $validated['location'] ?? null,
                'status' => 'scheduled',
            ]
        );

        $syncData = [
            $validated['lead_auditor_id'] => ['role_in_team' => 'ketua'],
        ];

        foreach ($validated['member_auditor_ids'] ?? [] as $memberId) {
            if ((int) $memberId !== (int) $validated['lead_auditor_id']) {
                $syncData[$memberId] = ['role_in_team' => 'anggota'];
            }
        }

        $schedule->auditors()->sync($syncData);
        ActivityLogger::log('ami_schedule.saved', $schedule);

        return back()->with('success', 'Jadwal & plotting Tim Auditor AMI berhasil disimpan.');
    }

    public function destroySchedule(AuditSchedule $schedule): RedirectResponse
    {
        ActivityLogger::log('ami_schedule.deleted', $schedule);
        $schedule->delete();

        return back()->with('success', 'Jadwal AMI berhasil dihapus.');
    }

    public function selfEvaluation(Request $request): View
    {
        $user = $request->user();
        $period = PeriodContext::current();

        $units = $user->isAuditee() && $user->unit_id
            ? Unit::whereKey($user->unit_id)->get()
            : Unit::where('is_active', true)->orderBy('type')->orderBy('name')->get();

        $selectedUnit = $user->isAuditee() && $user->unit_id
            ? $units->first()
            : ($units->firstWhere('id', $request->integer('unit_id')) ?? $units->first());

        $indicators = collect();
        $realizations = collect();

        if ($period && $selectedUnit) {
            $indicators = Indicator::with('standard')
                ->whereHas('standard', fn ($q) => $q->where('academic_period_id', $period->id))
                ->forUnit($selectedUnit)
                ->orderBy('standard_id')
                ->orderBy('code')
                ->get();

            $realizations = IndicatorRealization::withCount('evidences')
                ->where('academic_period_id', $period->id)
                ->where('unit_id', $selectedUnit->id)
                ->get()
                ->keyBy('indicator_id');
        }

        return view('evaluasi_ami.self_evaluation', compact('period', 'units', 'selectedUnit', 'indicators', 'realizations'));
    }

    public function saveSelfEvaluation(Request $request, Indicator $indicator): RedirectResponse
    {
        $user = $request->user();
        $period = PeriodContext::current();
        if (! $period) {
            return back()->with('error', 'Periode akademik aktif belum ditetapkan.');
        }

        $unitId = $user->isAuditee() ? $user->unit_id : $request->integer('unit_id');
        if (! $unitId) {
            return back()->with('error', 'Unit kerja tidak valid.');
        }

        $validated = $request->validate([
            'self_eval_status' => ['required', 'in:melampaui,tercapai,belum_tercapai'],
            'self_eval_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'self_eval_notes' => ['nullable', 'string'],
        ]);

        $realization = IndicatorRealization::updateOrCreate(
            [
                'academic_period_id' => $period->id,
                'indicator_id' => $indicator->id,
                'unit_id' => $unitId,
            ],
            [
                'self_eval_status' => $validated['self_eval_status'],
                'self_eval_score' => $validated['self_eval_score'] ?? null,
                'self_eval_notes' => $validated['self_eval_notes'] ?? null,
                'self_eval_submitted_at' => now(),
                'updated_by' => $user->id,
            ]
        );

        ActivityLogger::log('self_eval.saved', $realization);

        return back()->with('success', 'Evaluasi Diri indikator '.$indicator->code.' berhasil disimpan.');
    }

    public function assessmentsIndex(Request $request): View
    {
        $user = $request->user();
        $period = PeriodContext::current();

        $schedules = collect();
        if ($period) {
            $query = AuditSchedule::with(['unit', 'auditors'])
                ->withCount('assessments')
                ->where('academic_period_id', $period->id)
                ->orderBy('audit_start_date');

            if ($user->isAuditor()) {
                $query->whereHas('auditors', fn ($q) => $q->where('users.id', $user->id));
            }

            $schedules = $query->get();
        }

        return view('evaluasi_ami.assessments_index', compact('period', 'schedules'));
    }

    public function assessSchedule(Request $request, AuditSchedule $schedule): View
    {
        $user = $request->user();
        if ($user->isAuditor() && ! $schedule->hasAuditor($user)) {
            abort(403, 'Anda tidak ditugaskan sebagai auditor pada jadwal unit ini.');
        }

        $schedule->load(['academicPeriod', 'unit', 'auditors']);

        $indicators = Indicator::with('standard')
            ->whereHas('standard', fn ($q) => $q->where('academic_period_id', $schedule->academic_period_id))
            ->forUnit($schedule->unit)
            ->orderBy('standard_id')
            ->orderBy('code')
            ->get();

        $realizations = IndicatorRealization::with(['evidences', 'assessment.findings'])
            ->where('academic_period_id', $schedule->academic_period_id)
            ->where('unit_id', $schedule->unit_id)
            ->get()
            ->keyBy('indicator_id');

        return view('evaluasi_ami.assess', compact('schedule', 'indicators', 'realizations'));
    }

    public function saveAssessment(Request $request, AuditSchedule $schedule, Indicator $indicator): RedirectResponse
    {
        $user = $request->user();
        if ($user->isAuditor() && ! $schedule->hasAuditor($user)) {
            abort(403);
        }

        $validated = $request->validate([
            'desk_eval_notes' => ['nullable', 'string'],
            'visitation_notes' => ['nullable', 'string'],
            'audit_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'achievement_status' => ['required', 'in:melampaui,tercapai,belum_tercapai'],
            'recommendation' => ['nullable', 'string'],
        ]);

        $realization = IndicatorRealization::firstOrCreate(
            [
                'academic_period_id' => $schedule->academic_period_id,
                'indicator_id' => $indicator->id,
                'unit_id' => $schedule->unit_id,
            ],
            [
                'submission_status' => 'draft',
            ]
        );

        $assessment = AuditAssessment::updateOrCreate(
            [
                'audit_schedule_id' => $schedule->id,
                'realization_id' => $realization->id,
            ],
            [
                'auditor_id' => $user->id,
                'desk_eval_notes' => $validated['desk_eval_notes'] ?? null,
                'visitation_notes' => $validated['visitation_notes'] ?? null,
                'audit_score' => $validated['audit_score'] ?? null,
                'achievement_status' => $validated['achievement_status'],
                'recommendation' => $validated['recommendation'] ?? null,
                'assessed_at' => now(),
            ]
        );

        if ($schedule->status === 'scheduled') {
            $schedule->update(['status' => 'in_progress']);
        }

        ActivityLogger::log('audit_assessment.saved', $assessment);

        return back()->with('success', 'Penilaian audit indikator '.$indicator->code.' berhasil disimpan.');
    }

    public function finalizeSchedule(Request $request, AuditSchedule $schedule): RedirectResponse
    {
        $user = $request->user();
        if ($user->isAuditor() && ! $schedule->hasAuditor($user)) {
            abort(403);
        }

        $validated = $request->validate([
            'summary_notes' => ['nullable', 'string'],
        ]);

        $schedule->update([
            'status' => 'completed',
            'finalized_at' => now(),
            'finalized_by' => $user->id,
            'summary_notes' => $validated['summary_notes'] ?? $schedule->summary_notes,
        ]);

        ActivityLogger::log('ami_schedule.finalized', $schedule);

        return back()->with('success', 'Audit Mutu Internal unit '.$schedule->unit->name.' berhasil difinalisasi. Berita Acara siap dicetak.');
    }
}
