<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\RtmArchive;
use App\Services\ActivityLogger;
use App\Services\PeriodCloneService;
use App\Services\PeriodContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RtmController extends Controller
{
    public function index(): View
    {
        $period = PeriodContext::current();
        $periods = PeriodContext::all();

        $archives = RtmArchive::with(['academicPeriod', 'creator'])
            ->when($period, fn ($q) => $q->where('academic_period_id', $period->id))
            ->orderByDesc('meeting_date')
            ->get();

        return view('p4_peningkatan.rtm', compact('period', 'periods', 'archives'));
    }

    public function store(Request $request): RedirectResponse
    {
        $period = PeriodContext::current();
        if (! $period) {
            return back()->with('error', 'Periode akademik aktif belum ditetapkan.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'meeting_date' => ['required', 'date'],
            'chairperson' => ['required', 'string', 'max:150'],
            'attendees' => ['nullable', 'string'],
            'ami_summary' => ['required', 'string'],
            'strategic_decisions' => ['required', 'string'],
            'improvement_plan' => ['required', 'string'],
            'minutes_file' => ['nullable', 'file', 'mimes:pdf,docx', 'max:10240'],
        ]);

        $path = null;
        if ($request->hasFile('minutes_file')) {
            $path = $request->file('minutes_file')->store('rtm_minutes/'.$period->id, 'local');
        }

        $rtm = RtmArchive::create([
            'academic_period_id' => $period->id,
            'title' => $validated['title'],
            'meeting_date' => $validated['meeting_date'],
            'chairperson' => $validated['chairperson'],
            'attendees' => $validated['attendees'] ?? null,
            'ami_summary' => $validated['ami_summary'],
            'strategic_decisions' => $validated['strategic_decisions'],
            'improvement_plan' => $validated['improvement_plan'],
            'minutes_file_path' => $path,
            'created_by' => $request->user()->id,
        ]);

        ActivityLogger::log('rtm.created', $rtm);

        return back()->with('success', 'Arsip Rapat Tinjauan Manajemen (RTM) berhasil disimpan.');
    }

    public function downloadMinutes(RtmArchive $rtmArchive): StreamedResponse|RedirectResponse
    {
        if (! $rtmArchive->minutes_file_path || ! Storage::disk('local')->exists($rtmArchive->minutes_file_path)) {
            return back()->with('error', 'Berkas notulensi RTM tidak ditemukan.');
        }

        return Storage::disk('local')->download($rtmArchive->minutes_file_path);
    }

    public function clonePeriod(Request $request, PeriodCloneService $cloneService): RedirectResponse
    {
        $validated = $request->validate([
            'source_period_id' => ['required', 'exists:academic_periods,id'],
            'target_period_id' => ['required', 'exists:academic_periods,id', 'different:source_period_id'],
        ]);

        $source = AcademicPeriod::findOrFail($validated['source_period_id']);
        $target = AcademicPeriod::findOrFail($validated['target_period_id']);

        $result = $cloneService->cloneStandards($source, $target);

        return back()->with(
            'success',
            "Duplikasi selesai: {$result['standards']} standar dan {$result['indicators']} indikator disalin dari {$source->code} ke {$target->code}."
        );
    }
}
