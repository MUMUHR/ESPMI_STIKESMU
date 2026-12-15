@extends('layouts.app')

@section('title', 'Arsip RTM & Peningkatan Standar')
@section('breadcrumb', 'P4 PENINGKATAN › RTM & DUPLIKASI')

@section('content')
<div x-data="{ createRtmOpen: false }">
    <div class="flex flex-col justify-between gap-4 border-b-2 border-[#008B3D] pb-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-medium text-slate-500">STIKESMU &rsaquo; P4 Peningkatan &rsaquo; Arsip RTM &amp; Duplikasi Standar</p>
            <div class="mt-1 flex items-center gap-3">
                <span class="h-7 w-1.5 rounded-full bg-[#13522D]" aria-hidden="true"></span>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Arsip RTM &amp; Peningkatan Standar (P4)</h1>
            </div>
            <p class="mt-1 text-sm text-slate-600">Dokumentasi hasil Rapat Tinjauan Manajemen (RTM) serta fitur duplikasi standar untuk menaikkan target pada periode baru.</p>
        </div>

        @if(auth()->user()->isAdminLpm() && $period)
            <button type="button" @click="createRtmOpen = true" class="inline-flex min-h-[42px] items-center justify-center rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold tracking-wide text-white uppercase hover:bg-[#007031]">
                + Catat Arsip RTM
            </button>
        @endif
    </div>

    {{-- Panel Duplikasi Standar Antar Periode (Admin/LPM) --}}
    @if(auth()->user()->isAdminLpm() && $periods->count() >= 2)
        <div class="mt-6 rounded-md border border-emerald-300 bg-emerald-50/60 p-5">
            <h2 class="text-sm font-bold text-[#13522D] uppercase">Peningkatan Standar: Duplikasi Master Standar ke Periode Baru</h2>
            <p class="mt-1 text-xs text-slate-700">Salin seluruh standar dan indikator dari periode sebelumnya ke periode baru tanpa menyalin data realisasi/temuan lama, lalu sesuaikan target mutu pada menu Master Standar.</p>
            <form method="POST" action="{{ route('rtm.clone-period') }}" class="mt-4 flex flex-wrap items-end gap-3" data-confirm="Salin seluruh master standar dan indikator ke periode tujuan?" data-confirm-title="Duplikasi Standar?" data-confirm-type="primary" data-confirm-btn="Ya, Duplikasi">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase">Periode Sumber</label>
                    <select name="source_period_id" required class="mt-1 rounded-lg border-slate-300 text-sm">
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->code }} - {{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase">Periode Tujuan</label>
                    <select name="target_period_id" required class="mt-1 rounded-lg border-slate-300 text-sm">
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}" @selected($loop->last)>{{ $p->code }} - {{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="min-h-[38px] rounded-lg bg-[#13522D] px-4 py-2 text-xs font-bold text-white hover:bg-[#0D3B20]">
                    Duplikasi Standar Sekarang
                </button>
            </form>
        </div>
    @endif

    {{-- Daftar Arsip RTM --}}
    <div class="mt-6 space-y-4">
        @forelse($archives as $rtm)
            <article class="rounded-md border border-slate-300 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 pb-3">
                    <div>
                        <span class="rounded bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-[#13522D]">{{ $rtm->meeting_date->format('d/m/Y') }}</span>
                        <h2 class="mt-2 text-lg font-bold text-slate-900">{{ $rtm->title }}</h2>
                        <p class="text-xs text-slate-600">Pimpinan Rapat: <strong>{{ $rtm->chairperson }}</strong> | Periode {{ $rtm->academicPeriod->code }}</p>
                    </div>
                    @if($rtm->minutes_file_path)
                        <a href="{{ route('rtm.download', $rtm) }}" class="rounded-lg bg-[#008B3D] px-3.5 py-2 text-xs font-bold text-white hover:bg-[#007031]">Unduh Notulensi PDF</a>
                    @endif
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-3 text-xs leading-relaxed text-slate-700">
                    <div class="rounded-lg bg-slate-50 p-3.5">
                        <h3 class="font-bold text-slate-900 uppercase">Ringkasan Hasil AMI</h3>
                        <p class="mt-1">{{ $rtm->ami_summary }}</p>
                    </div>
                    <div class="rounded-lg bg-slate-50 p-3.5">
                        <h3 class="font-bold text-slate-900 uppercase">Keputusan Strategis</h3>
                        <p class="mt-1">{{ $rtm->strategic_decisions }}</p>
                    </div>
                    <div class="rounded-lg bg-slate-50 p-3.5">
                        <h3 class="font-bold text-slate-900 uppercase">Rencana Peningkatan Standar</h3>
                        <p class="mt-1">{{ $rtm->improvement_plan }}</p>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-md border border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                Belum ada arsip Rapat Tinjauan Manajemen pada periode ini.
            </div>
        @endforelse
    </div>

    @if(auth()->user()->isAdminLpm() && $period)
        <div x-show="createRtmOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4 backdrop-blur-sm" @click.self="createRtmOpen = false" @keydown.escape.window="createRtmOpen = false">
            <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-md border border-slate-200 bg-white p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <h2 class="text-base font-bold text-slate-900">Catat Arsip Rapat Tinjauan Manajemen (RTM)</h2>
                    <button type="button" @click="createRtmOpen = false" aria-label="Tutup" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">&times;</button>
                </div>
                <form method="POST" action="{{ route('rtm.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Judul RTM</label>
                        <input name="title" type="text" required placeholder="RTM Evaluasi Hasil AMI Tahun Akademik {{ $period->code }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Tanggal RTM</label>
                            <input name="meeting_date" type="date" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Pimpinan Rapat</label>
                            <input name="chairperson" type="text" required placeholder="Ketua STIKesMu Lhokseumawe" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Ringkasan Hasil AMI</label>
                        <textarea name="ami_summary" rows="2" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Keputusan Strategis Pimpinan</label>
                        <textarea name="strategic_decisions" rows="2" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Rencana Peningkatan Target Standar</label>
                        <textarea name="improvement_plan" rows="2" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Lampiran Notulensi / Daftar Hadir (PDF, opsional)</label>
                        <input name="minutes_file" type="file" accept=".pdf,.docx" class="mt-1 block w-full text-xs">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="createRtmOpen = false" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Batal</button>
                        <button type="submit" class="rounded-lg bg-[#13522D] px-4 py-2 text-xs font-bold text-white hover:bg-[#0D3B20]">Simpan Arsip RTM</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
