@extends('layouts.app')

@section('title', 'Audit Unit: '.$schedule->unit->name)
@section('breadcrumb', 'E EVALUASI › PEMERIKSAAN AMI')

@section('content')
<div class="flex flex-col justify-between gap-4 rounded-md border border-slate-300 bg-white p-5 lg:flex-row lg:items-center">
    <div>
        <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-700">{{ $schedule->unit->code }}</span>
        <h1 class="mt-2 text-xl font-bold text-slate-900">Pemeriksaan AMI: {{ $schedule->unit->name }}</h1>
        <p class="mt-1 text-xs text-slate-600">
            Periode {{ $schedule->academicPeriod->code }} | {{ $schedule->audit_start_date->format('d/m/Y') }} - {{ $schedule->audit_end_date->format('d/m/Y') }}
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('reports.pdf.berita-acara', $schedule) }}" target="_blank" class="rounded-lg border border-[#008B3D] bg-white px-4 py-2 text-xs font-bold text-[#008B3D] hover:bg-emerald-50">
            Cetak Berita Acara PDF
        </a>
        <form method="POST" action="{{ route('ami.assessments.finalize', $schedule) }}" data-confirm="Finalisasi hasil audit unit ini agar Berita Acara AMI siap disahkan?" data-confirm-title="Finalisasi AMI?" data-confirm-type="primary" data-confirm-btn="Ya, Finalisasi">
            @csrf
            <button type="submit" class="rounded-lg bg-[#13522D] px-4 py-2 text-xs font-bold text-white hover:bg-[#0D3B20]">
                Finalisasi AMI
            </button>
        </form>
        <a href="{{ route('ami.assessments.index') }}" class="rounded-lg bg-red-600 px-4 py-2 text-xs font-bold text-white hover:bg-red-700">&larr; Kembali</a>
    </div>
</div>

<div class="mt-6 space-y-5">
    @foreach($indicators as $ind)
        @php
            $real = $realizations->get($ind->id);
            $ass = $real?->assessment;
        @endphp
        <div x-data="{ findingOpen: false }" class="rounded-md border border-slate-300 bg-white p-5 shadow-sm">
            <div class="grid gap-6 lg:grid-cols-12">
                {{-- Kiri: Data Auditee & Eviden --}}
                <div class="lg:col-span-6 space-y-3 border-b border-slate-200 pb-4 lg:border-b-0 lg:border-r lg:pr-6 lg:pb-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-700">{{ $ind->code }}</span>
                        <span class="rounded bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-[#13522D]">Target: {{ $ind->target_value }}</span>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900">{{ $ind->statement }}</h2>
                    <p class="text-xs text-slate-600">{{ $ind->indicator_text }}</p>

                    <div class="rounded-lg bg-slate-50 p-3 text-xs space-y-1">
                        <p><strong>Realisasi Auditee:</strong> {{ $real?->realization_value ?? 'Belum diisi' }}</p>
                        <p><strong>Narasi:</strong> {{ $real?->narrative ?? '-' }}</p>
                        <p><strong>Evaluasi Diri:</strong> {{ $real?->self_eval_status ? strtoupper(str_replace('_', ' ', $real->self_eval_status)) : 'Belum diisi' }} {{ $real?->self_eval_notes ? '('.$real->self_eval_notes.')' : '' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-bold text-slate-600 uppercase">Bukti Pelaksanaan (Eviden):</p>
                        <div class="mt-1.5 flex flex-wrap gap-2">
                            @forelse($real?->evidences ?? [] as $ev)
                                <a href="{{ route('evidences.download', $ev) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-[#008B3D] hover:bg-emerald-100">
                                    {{ $ev->evidence_type === 'link' ? '[Link]' : '[File]' }} {{ $ev->title }}
                                </a>
                            @empty
                                <span class="text-xs text-red-600">Belum ada eviden diunggah.</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Kanan: Form Penilaian Auditor --}}
                <div class="lg:col-span-6">
                    <form method="POST" action="{{ route('ami.assessments.save', [$schedule, $ind]) }}" class="space-y-3">
                        @csrf
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase">Status Ketercapaian</label>
                                <select name="achievement_status" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                    <option value="tercapai" @selected($ass?->achievement_status === 'tercapai')>Tercapai</option>
                                    <option value="melampaui" @selected($ass?->achievement_status === 'melampaui')>Melampaui</option>
                                    <option value="belum_tercapai" @selected($ass?->achievement_status === 'belum_tercapai')>Belum Tercapai</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase">Skor Audit (0-100)</label>
                                <input name="audit_score" type="number" step="0.01" min="0" max="100" value="{{ $ass?->audit_score }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Catatan Desk Evaluation / Daftar Tilik</label>
                            <textarea name="desk_eval_notes" rows="2" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">{{ $ass?->desk_eval_notes }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Catatan Visitasi Lapangan</label>
                            <textarea name="visitation_notes" rows="2" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">{{ $ass?->visitation_notes }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Rekomendasi Auditor</label>
                            <input name="recommendation" type="text" value="{{ $ass?->recommendation }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <button type="submit" class="rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold text-white hover:bg-[#007031]">Simpan Penilaian</button>
                            @if($ass)
                                <button type="button" @click="findingOpen = !findingOpen" class="rounded-lg border border-red-300 bg-red-50 px-3 py-2 text-xs font-bold text-red-700 hover:bg-red-100">
                                    + Catat Temuan ({{ $ass->findings->count() }})
                                </button>
                            @endif
                        </div>
                    </form>

                    {{-- Form Cepat Tambah Temuan (P3) --}}
                    @if($ass)
                        <form x-show="findingOpen" x-cloak method="POST" action="{{ route('findings.store', $ass) }}" class="mt-4 space-y-3 rounded-lg border border-red-200 bg-red-50/60 p-4">
                            @csrf
                            <h3 class="text-xs font-bold text-red-800 uppercase">Buat Temuan Audit Baru (P3)</h3>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase">Klasifikasi</label>
                                <select name="classification" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                    <option value="mayor">KTS Mayor</option>
                                    <option value="minor">KTS Minor</option>
                                    <option value="observasi">Observasi (OB)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase">Uraian Ketidaksesuaian</label>
                                <textarea name="description" rows="2" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm"></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase">Rekomendasi Perbaikan</label>
                                <textarea name="recommendation" rows="2" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm"></textarea>
                            </div>
                            <button type="submit" class="rounded-lg bg-red-700 px-4 py-2 text-xs font-bold text-white hover:bg-red-800">Simpan Temuan</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
