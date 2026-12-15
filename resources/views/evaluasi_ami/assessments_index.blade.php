@extends('layouts.app')

@section('title', 'Penilaian Auditor (AMI)')
@section('breadcrumb', 'E EVALUASI › PENILAIAN AUDITOR')

@section('content')
<div class="flex flex-col justify-between gap-4 border-b-2 border-[#008B3D] pb-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-xs font-medium text-slate-500">STIKESMU &rsaquo; E Evaluasi &rsaquo; Penilaian Auditor (AMI)</p>
        <div class="mt-1 flex items-center gap-3">
            <span class="h-7 w-1.5 rounded-full bg-[#13522D]" aria-hidden="true"></span>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Ruang Kerja Penilaian Auditor (AMI)</h1>
        </div>
        <p class="mt-1 text-sm text-slate-600">Pilih jadwal unit yang ditugaskan kepada Anda untuk melakukan desk evaluation, visitasi, dan penilaian skor.</p>
    </div>
</div>

<div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
    @forelse($schedules as $sch)
        <article class="flex flex-col justify-between rounded-md border border-slate-300 bg-white p-5 shadow-sm">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-700">{{ $sch->unit->code }}</span>
                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase {{ $sch->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">
                        {{ str_replace('_', ' ', $sch->status) }}
                    </span>
                </div>
                <h2 class="mt-3 text-base font-bold text-slate-900">{{ $sch->unit->name }}</h2>
                <p class="mt-1 text-xs text-slate-600">
                    Jadwal: {{ $sch->audit_start_date->format('d/m/Y') }} - {{ $sch->audit_end_date->format('d/m/Y') }} ({{ ucfirst($sch->method) }})
                </p>
                <p class="mt-1 text-xs font-medium text-[#13522D]">Indikator Dinilai: {{ $sch->assessments_count }}</p>
            </div>
            <div class="mt-5 flex items-center justify-between gap-2 border-t border-slate-200 pt-4">
                <a href="{{ route('ami.assessments.show', $sch) }}" class="rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold text-white hover:bg-[#007031]">
                    Mulai / Lanjutkan Audit
                </a>
                <a href="{{ route('reports.pdf.berita-acara', $sch) }}" target="_blank" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Berita Acara
                </a>
            </div>
        </article>
    @empty
        <div class="col-span-full rounded-md border border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
            Belum ada jadwal AMI yang ditugaskan pada periode ini.
        </div>
    @endforelse
</div>
@endsection
