<?php

namespace App\Http\Controllers;

use App\Models\AuditSchedule;
use App\Models\Evidence;
use App\Models\Indicator;
use App\Models\IndicatorRealization;
use App\Models\Unit;
use App\Services\ActivityLogger;
use App\Services\PeriodContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RealizationController extends Controller
{
    public function index(Request $request): View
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
        $filledCount = 0;
        $totalIndicators = 0;

        if ($period && $selectedUnit) {
            $baseQuery = Indicator::with(['standard.category'])
                ->whereHas('standard', fn ($q) => $q->where('academic_period_id', $period->id))
                ->forUnit($selectedUnit)
                ->orderBy('standard_id')
                ->orderBy('code');

            $allIndicatorIds = (clone $baseQuery)->pluck('id');
            $totalIndicators = $allIndicatorIds->count();

            $indicators = $baseQuery->paginate(5)->withQueryString();

            $realizations = IndicatorRealization::with('evidences')
                ->where('academic_period_id', $period->id)
                ->where('unit_id', $selectedUnit->id)
                ->whereIn('indicator_id', $allIndicatorIds)
                ->get()
                ->keyBy('indicator_id');

            $filledCount = $allIndicatorIds->filter(function ($indId) use ($realizations) {
                $r = $realizations->get($indId);

                return $r && ($r->realization_value || $r->evidences->isNotEmpty());
            })->count();
        }

        $progressPct = $totalIndicators > 0 ? round(($filledCount / $totalIndicators) * 100, 1) : 0;

        return view('p2_pelaksanaan.index', compact(
            'period',
            'units',
            'selectedUnit',
            'indicators',
            'realizations',
            'filledCount',
            'totalIndicators',
            'progressPct'
        ));
    }

    public function save(Request $request, Indicator $indicator): RedirectResponse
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
            'realization_value' => ['required', 'string', 'max:150'],
            'narrative' => ['nullable', 'string'],
            'submission_status' => ['required', 'in:draft,submitted'],
            'evidence_title' => ['nullable', 'string', 'max:200'],
            'evidence_type' => ['nullable', 'in:file,link'],
            'file' => ['nullable', 'file', 'mimes:pdf,xlsx,xls,docx,doc,jpg,jpeg,png', 'max:10240'],
            'external_url' => ['nullable', 'url:http,https', 'max:500'],
        ]);

        $realization = IndicatorRealization::updateOrCreate(
            [
                'academic_period_id' => $period->id,
                'indicator_id' => $indicator->id,
                'unit_id' => $unitId,
            ],
            [
                'realization_value' => $validated['realization_value'],
                'narrative' => $validated['narrative'] ?? null,
                'submission_status' => $validated['submission_status'],
                'updated_by' => $user->id,
            ]
        );

        ActivityLogger::log('realization.saved', $realization);

        $evType = $validated['evidence_type'] ?? 'file';
        $hasFile = $evType === 'file' && $request->hasFile('file');
        $hasLink = $evType === 'link' && ! empty($validated['external_url']);

        if ($hasFile || $hasLink) {
            $filePath = null;
            $fileName = null;
            $fileSize = null;
            $mimeType = null;

            if ($hasFile) {
                $uploaded = $request->file('file');
                $filePath = $uploaded->store('evidences/'.$period->id.'/'.$unitId, 'local');
                $fileName = $uploaded->getClientOriginalName();
                $fileSize = $uploaded->getSize();
                $mimeType = $uploaded->getMimeType();
            }

            $evidence = $realization->evidences()->create([
                'title' => trim((string) ($validated['evidence_title'] ?? '')) ?: ($fileName ?: 'Tautan Eviden '.$indicator->code),
                'evidence_type' => $evType,
                'file_path' => $filePath,
                'file_name' => $fileName,
                'file_size' => $fileSize,
                'mime_type' => $mimeType,
                'external_url' => $hasLink ? $validated['external_url'] : null,
                'uploaded_by' => $user->id,
            ]);

            ActivityLogger::log('evidence.uploaded', $evidence);

            return back()->with('success', 'Realisasi capaian & bukti eviden indikator '.$indicator->code.' berhasil disimpan.');
        }

        return back()->with('success', 'Realisasi capaian indikator '.$indicator->code.' berhasil disimpan.');
    }

    public function storeEvidence(Request $request, Indicator $indicator): RedirectResponse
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
            'title' => ['required', 'string', 'max:200'],
            'evidence_type' => ['required', 'in:file,link'],
            'file' => ['required_if:evidence_type,file', 'nullable', 'file', 'mimes:pdf,xlsx,xls,docx,doc,jpg,jpeg,png', 'max:10240'],
            'external_url' => ['required_if:evidence_type,link', 'nullable', 'url:http,https', 'max:500'],
        ]);

        $realization = IndicatorRealization::firstOrCreate(
            [
                'academic_period_id' => $period->id,
                'indicator_id' => $indicator->id,
                'unit_id' => $unitId,
            ],
            [
                'submission_status' => 'draft',
                'updated_by' => $user->id,
            ]
        );

        $filePath = null;
        $fileName = null;
        $fileSize = null;
        $mimeType = null;

        if ($validated['evidence_type'] === 'file' && $request->hasFile('file')) {
            $uploaded = $request->file('file');
            $filePath = $uploaded->store('evidences/'.$period->id.'/'.$unitId, 'local');
            $fileName = $uploaded->getClientOriginalName();
            $fileSize = $uploaded->getSize();
            $mimeType = $uploaded->getMimeType();
        }

        $evidence = $realization->evidences()->create([
            'title' => $validated['title'],
            'evidence_type' => $validated['evidence_type'],
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'external_url' => $validated['evidence_type'] === 'link' ? $validated['external_url'] : null,
            'uploaded_by' => $user->id,
        ]);

        ActivityLogger::log('evidence.uploaded', $evidence);

        return back()->with('success', 'Bukti pelaksanaan (eviden) berhasil dilampirkan.');
    }

    public function downloadEvidence(Request $request, Evidence $evidence): StreamedResponse|RedirectResponse
    {
        $user = $request->user();
        $realization = $evidence->realization;

        if ($user->isAuditee() && $realization->unit_id !== $user->unit_id) {
            abort(403, 'Anda hanya dapat mengakses eviden milik unit kerja Anda.');
        }

        if ($user->isAuditor()) {
            $assigned = AuditSchedule::where('academic_period_id', $realization->academic_period_id)
                ->where('unit_id', $realization->unit_id)
                ->whereHas('auditors', fn ($q) => $q->where('users.id', $user->id))
                ->exists();
            if (! $assigned) {
                abort(403, 'Anda tidak ditugaskan mengaudit unit kerja ini.');
            }
        }

        if ($evidence->evidence_type === 'link' && $evidence->external_url) {
            return redirect()->away($evidence->external_url);
        }

        if (! $evidence->file_path || ! Storage::disk('local')->exists($evidence->file_path)) {
            return back()->with('error', 'File eviden tidak ditemukan di server.');
        }

        return Storage::disk('local')->download($evidence->file_path, $evidence->file_name ?: 'eviden.pdf');
    }

    public function destroyEvidence(Request $request, Evidence $evidence): RedirectResponse
    {
        $user = $request->user();
        if ($user->isAuditee() && $evidence->realization->unit_id !== $user->unit_id) {
            abort(403);
        }

        if ($evidence->file_path && Storage::disk('local')->exists($evidence->file_path)) {
            Storage::disk('local')->delete($evidence->file_path);
        }

        ActivityLogger::log('evidence.deleted', $evidence);
        $evidence->delete();

        return back()->with('success', 'Eviden berhasil dihapus.');
    }
}
