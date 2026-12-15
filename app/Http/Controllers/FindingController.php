<?php

namespace App\Http\Controllers;

use App\Models\AuditAssessment;
use App\Models\AuditFinding;
use App\Models\FollowUpPlan;
use App\Services\ActivityLogger;
use App\Services\FindingCodeGenerator;
use App\Services\PeriodContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FindingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $period = PeriodContext::current();

        $findings = collect();
        if ($period) {
            $query = AuditFinding::with([
                'assessment.auditSchedule.unit',
                'assessment.realization.indicator',
                'followUpPlan',
                'creator',
                'verifier',
            ])->whereHas('assessment.auditSchedule', fn ($q) => $q->where('academic_period_id', $period->id))
                ->orderByDesc('created_at');

            if ($user->isAuditee() && $user->unit_id) {
                $query->whereHas('assessment.auditSchedule', fn ($q) => $q->where('unit_id', $user->unit_id));
            } elseif ($user->isAuditor()) {
                $query->whereHas('assessment.auditSchedule.auditors', fn ($q) => $q->where('users.id', $user->id));
            }

            if ($request->filled('classification')) {
                $query->where('classification', $request->string('classification'));
            }
            if ($request->filled('status')) {
                $query->where('status', $request->string('status'));
            }

            $findings = $query->get();
        }

        return view('p3_pengendalian.findings', compact('period', 'findings'));
    }

    public function store(Request $request, AuditAssessment $assessment): RedirectResponse
    {
        $user = $request->user();
        $schedule = $assessment->auditSchedule;

        if ($user->isAuditor() && ! $schedule->hasAuditor($user)) {
            abort(403);
        }

        $validated = $request->validate([
            'classification' => ['required', 'in:mayor,minor,observasi'],
            'description' => ['required', 'string'],
            'recommendation' => ['required', 'string'],
        ]);

        $code = FindingCodeGenerator::generate($schedule->unit, (int) $schedule->audit_start_date->format('Y'));

        $finding = AuditFinding::create([
            'finding_code' => $code,
            'audit_assessment_id' => $assessment->id,
            'classification' => $validated['classification'],
            'description' => $validated['description'],
            'recommendation' => $validated['recommendation'],
            'status' => 'open',
            'created_by' => $user->id,
        ]);

        ActivityLogger::log('finding.created', $finding);

        return back()->with('success', 'Temuan audit '.$code.' berhasil dicatat.');
    }

    public function storeRtl(Request $request, AuditFinding $finding): RedirectResponse
    {
        $user = $request->user();
        $unitId = $finding->assessment->auditSchedule->unit_id;

        if ($user->isAuditee() && $user->unit_id !== $unitId) {
            abort(403);
        }

        $validated = $request->validate([
            'root_cause' => ['required', 'string'],
            'action_plan' => ['required', 'string'],
            'pic_name' => ['required', 'string', 'max:150'],
            'due_date' => ['required', 'date'],
            'proof_type' => ['nullable', 'in:file,link'],
            'proof_file' => ['required_if:proof_type,file', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png,docx,xlsx', 'max:10240'],
            'proof_external_url' => ['required_if:proof_type,link', 'nullable', 'url:http,https', 'max:500'],
        ]);

        $proofPath = $finding->followUpPlan?->proof_file_path;
        if (($validated['proof_type'] ?? null) === 'file' && $request->hasFile('proof_file')) {
            $proofPath = $request->file('proof_file')->store('rtl_proofs/'.$finding->id, 'local');
        }

        $rtl = FollowUpPlan::updateOrCreate(
            ['audit_finding_id' => $finding->id],
            [
                'root_cause' => $validated['root_cause'],
                'action_plan' => $validated['action_plan'],
                'pic_name' => $validated['pic_name'],
                'due_date' => $validated['due_date'],
                'proof_type' => $validated['proof_type'] ?? null,
                'proof_file_path' => ($validated['proof_type'] ?? null) === 'file' ? $proofPath : null,
                'proof_external_url' => ($validated['proof_type'] ?? null) === 'link' ? $validated['proof_external_url'] : null,
                'submitted_by' => $user->id,
                'submitted_at' => now(),
            ]
        );

        $finding->update(['status' => 'in_progress']);
        ActivityLogger::log('rtl.submitted', $rtl);

        return back()->with('success', 'Rencana Tindak Lanjut (RTL) temuan '.$finding->finding_code.' berhasil disimpan.');
    }

    public function verify(Request $request, AuditFinding $finding): RedirectResponse
    {
        $user = $request->user();
        $schedule = $finding->assessment->auditSchedule;

        if ($user->isAuditor() && ! $schedule->hasAuditor($user)) {
            abort(403);
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:closed,in_progress'],
            'verification_notes' => ['nullable', 'string'],
        ]);

        if ($validated['decision'] === 'closed' && ! $finding->followUpPlan && ! $user->isAdminLpm()) {
            return back()->with('error', 'Temuan tidak dapat ditutup sebelum Auditee mengisi RTL.');
        }

        $finding->update([
            'status' => $validated['decision'],
            'verified_by' => $user->id,
            'verified_at' => $validated['decision'] === 'closed' ? now() : null,
            'verification_notes' => $validated['verification_notes'] ?? null,
        ]);

        ActivityLogger::log('finding.verified', $finding, ['status' => $validated['decision']]);

        return back()->with('success', 'Status temuan '.$finding->finding_code.' diperbarui menjadi '.strtoupper(str_replace('_', ' ', $validated['decision'])).'.');
    }

    public function downloadProof(FollowUpPlan $followUpPlan): StreamedResponse|RedirectResponse
    {
        if ($followUpPlan->proof_type === 'link' && $followUpPlan->proof_external_url) {
            return redirect()->away($followUpPlan->proof_external_url);
        }

        if (! $followUpPlan->proof_file_path || ! Storage::disk('local')->exists($followUpPlan->proof_file_path)) {
            return back()->with('error', 'Berkas bukti perbaikan tidak ditemukan.');
        }

        return Storage::disk('local')->download($followUpPlan->proof_file_path);
    }
}
