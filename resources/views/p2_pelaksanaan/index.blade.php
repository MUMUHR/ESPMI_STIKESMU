@extends('layouts.app')

@section('title', 'Pelaksanaan & Eviden')
@section('breadcrumb', 'P2 PELAKSANAAN › EVIDEN')

@section('content')
@php
    $canEdit = auth()->user()->hasRole(['admin_lpm', 'auditee']) && $period && (! $period->isLocked() || auth()->user()->isAdminLpm());
@endphp

<div class="flex flex-col justify-between gap-4 border-b-2 border-[#008B3D] pb-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-xs font-medium text-slate-500">STIKESMU &rsaquo; P2 Pelaksanaan &rsaquo; Capaian &amp; Eviden</p>
        <div class="mt-1 flex items-center gap-3">
            <span class="h-7 w-1.5 rounded-full bg-[#13522D]" aria-hidden="true"></span>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Pelaksanaan Standar &amp; Repositori Eviden</h1>
        </div>
        <p class="mt-1 text-sm text-slate-600">Input realisasi capaian standar dan unggah bukti pelaksanaan (file PDF/Excel atau tautan Google Drive).</p>
    </div>

    @if(! auth()->user()->isAuditee() && $units->isNotEmpty())
        <form method="GET" class="flex items-center gap-2">
            <label for="unit_id" class="text-xs font-bold text-slate-600 uppercase">Unit:</label>
            <select id="unit_id" name="unit_id" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                @foreach($units as $u)
                    <option value="{{ $u->id }}" @selected($selectedUnit && $selectedUnit->id === $u->id)>{{ $u->code }} - {{ $u->name }}</option>
                @endforeach
            </select>
        </form>
    @endif
</div>

{{-- Banner Progres Kelengkapan --}}
<div class="mt-6 rounded-md border border-slate-300 bg-white p-5">
    <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
        <span class="font-bold text-slate-800">
            Progres Kelengkapan Unit: {{ $selectedUnit?->name ?? '-' }}
        </span>
        <span class="font-bold tabular-nums text-[#008B3D]">
            {{ $filledCount }} / {{ $totalIndicators }} Indikator ({{ $progressPct }}%)
        </span>
    </div>
    <div class="mt-3 h-3 w-full overflow-hidden rounded-full bg-slate-200">
        <div class="h-full rounded-full bg-[#008B3D] transition-all duration-300" style="width: {{ $progressPct }}%"></div>
    </div>
</div>

{{-- Daftar Indikator Pelaksanaan --}}
<div class="mt-6 space-y-4">
    @forelse($indicators as $ind)
        @php
            $real = $realizations->get($ind->id);
        @endphp
        <div x-data="{ evType: 'file', showForm: false, fileName: '', fileSize: '' }" class="rounded-md border border-slate-300 bg-white p-5 shadow-sm">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-700">{{ $ind->code }}</span>
                        <span class="rounded bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-[#13522D]">Target: {{ $ind->target_value }}</span>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $real && $real->submission_status === 'submitted' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                            {{ $real && $real->submission_status === 'submitted' ? 'Terkirim' : ($real ? 'Draft' : 'Belum Diisi') }}
                        </span>
                    </div>
                    <h2 class="mt-2 text-base font-bold text-slate-900">{{ $ind->statement }}</h2>
                    <p class="mt-1 text-xs text-slate-600">{{ $ind->indicator_text }}</p>

                    @if($real)
                        <div class="mt-3 rounded-lg bg-slate-50 p-3 text-xs text-slate-700">
                            <p><strong>Realisasi:</strong> {{ $real->realization_value ?? '-' }}</p>
                            @if($real->narrative)
                                <p class="mt-1"><strong>Narasi:</strong> {{ $real->narrative }}</p>
                            @endif
                        </div>
                    @endif

                    {{-- Daftar Eviden dengan UX Aksi Jelas (Unduh/Buka + Hapus) --}}
                    @if($real && $real->evidences->isNotEmpty())
                        <div class="mt-3 space-y-2">
                            <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Bukti Pelaksanaan Terlampir ({{ $real->evidences->count() }})</p>
                            <div class="flex flex-col gap-2">
                                @foreach($real->evidences as $ev)
                                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-md border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs">
                                        <div class="flex min-w-0 items-center gap-2.5">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-emerald-100 text-[#008B3D]">
                                                <i class="bx {{ $ev->evidence_type === 'link' ? 'bx-link' : 'bx-file' }} text-base" aria-hidden="true"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-slate-800">{{ $ev->title }}</p>
                                                <p class="text-[11px] text-slate-500">
                                                    {{ $ev->evidence_type === 'link' ? 'Tautan Eksternal' : ($ev->file_name ?: 'Berkas Dokumen') }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex shrink-0 items-center gap-2">
                                            <a
                                                href="{{ route('evidences.download', $ev) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 rounded-md border border-emerald-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-[#008B3D] transition hover:bg-emerald-50"
                                            >
                                                <i class="bx {{ $ev->evidence_type === 'link' ? 'bx-link-external' : 'bx-download' }} text-sm" aria-hidden="true"></i>
                                                <span>{{ $ev->evidence_type === 'link' ? 'Buka' : 'Unduh' }}</span>
                                            </a>
                                            @if($canEdit)
                                                <form method="POST" action="{{ route('evidences.destroy', $ev) }}" data-confirm="Bukti pelaksanaan '{{ $ev->title }}' akan dihapus permanen." data-confirm-title="Hapus Eviden?" data-confirm-btn="Ya, Hapus">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        title="Hapus bukti eviden ini"
                                                        class="inline-flex items-center gap-1 rounded-md border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-600 hover:text-white"
                                                    >
                                                        <i class="bx bx-trash text-sm" aria-hidden="true"></i>
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                @if($canEdit)
                    <button type="button" @click="showForm = true" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold text-white hover:bg-[#007031]">
                        <i class="bx bx-edit-alt text-base leading-none" aria-hidden="true"></i>
                        <span>Isi Capaian &amp; Eviden</span>
                    </button>
                @endif
            </div>

            {{-- Modal Pop-up Isi Capaian & Eviden (Vertikal Atas-Bawah + Dropzone Modern + Tombol di Footer) --}}
            @if($canEdit)
                <div
                    x-show="showForm"
                    x-cloak
                    role="dialog"
                    aria-modal="true"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4 backdrop-blur-sm"
                    @click.self="showForm = false"
                    @keydown.escape.window="showForm = false"
                >
                    <form
                        method="POST"
                        action="{{ route('realizations.save', $ind) }}"
                        enctype="multipart/form-data"
                        class="flex max-h-[90vh] w-full max-w-xl flex-col overflow-hidden rounded-md border border-slate-200 bg-white shadow-2xl"
                    >
                        @csrf
                        <input type="hidden" name="unit_id" value="{{ $selectedUnit->id }}">

                        {{-- Header Modal --}}
                        <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-6 py-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-700">{{ $ind->code }}</span>
                                    <span class="rounded bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-[#13522D]">Target: {{ $ind->target_value }}</span>
                                </div>
                                <h3 class="mt-2 text-base font-bold text-slate-900">Isi Realisasi Capaian &amp; Unggah Eviden</h3>
                                <p class="mt-0.5 text-xs text-slate-600">{{ $ind->statement }}</p>
                            </div>
                            <button type="button" @click="showForm = false" aria-label="Tutup modal" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">
                                <i class="bx bx-x text-2xl leading-none" aria-hidden="true"></i>
                            </button>
                        </div>

                        {{-- Body Modal (Vertikal Atas-Bawah) --}}
                        <div class="flex-1 space-y-6 overflow-y-auto px-6 py-5">
                            {{-- Bagian 1: Realisasi Capaian --}}
                            <div class="space-y-4">
                                <h4 class="flex items-center gap-2 text-xs font-bold tracking-wider text-[#13522D] uppercase">
                                    <i class="bx bx-task text-base" aria-hidden="true"></i>
                                    <span>1. Input Realisasi Capaian</span>
                                </h4>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700">Capaian Realisasi <span class="text-red-600">*</span></label>
                                        <input name="realization_value" type="text" required value="{{ $real?->realization_value }}" placeholder="Contoh: 92% / Tersedia SK" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700">Status Pengisian</label>
                                        <select name="submission_status" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                                            <option value="draft" @selected($real?->submission_status === 'draft')>Simpan sebagai Draft</option>
                                            <option value="submitted" @selected($real?->submission_status === 'submitted')>Terkirim (Siap Evaluasi)</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700">Narasi Pelaksanaan</label>
                                    <textarea name="narrative" rows="3" placeholder="Jelaskan singkat realisasi pelaksanaan standar pada unit Anda..." class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">{{ $real?->narrative }}</textarea>
                                </div>
                            </div>

                            {{-- Bagian 2: Lampirkan Bukti Eviden (Opsional / Hybrid) --}}
                            <div class="space-y-4 border-t border-slate-200 pt-5">
                                <div class="flex items-center justify-between">
                                    <h4 class="flex items-center gap-2 text-xs font-bold tracking-wider text-[#13522D] uppercase">
                                        <i class="bx bx-cloud-upload text-base" aria-hidden="true"></i>
                                        <span>2. Lampirkan Bukti / Eviden (Opsional)</span>
                                    </h4>
                                    <span class="text-[11px] text-slate-500">Bisa ditambah berkali-kali</span>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700">Nama Bukti / Dokumen</label>
                                    <input name="evidence_title" type="text" placeholder="Contoh: Rekap RPS Semester Ganjil 2026" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                                </div>

                                {{-- Toggle Upload File vs Tautan Link --}}
                                <div class="grid grid-cols-2 gap-2 rounded-lg border border-slate-200 bg-slate-50 p-1">
                                    <button
                                        type="button"
                                        @click="evType = 'file'"
                                        :class="evType === 'file' ? 'bg-white text-[#13522D] shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900 font-medium'"
                                        class="flex items-center justify-center gap-1.5 rounded-md py-2 text-xs transition"
                                    >
                                        <i class="bx bx-file text-base" aria-hidden="true"></i>
                                        <span>Upload File / Gambar</span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="evType = 'link'"
                                        :class="evType === 'link' ? 'bg-white text-[#13522D] shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900 font-medium'"
                                        class="flex items-center justify-center gap-1.5 rounded-md py-2 text-xs transition"
                                    >
                                        <i class="bx bx-link text-base" aria-hidden="true"></i>
                                        <span>Tautan Google Drive</span>
                                    </button>
                                </div>
                                <input type="hidden" name="evidence_type" :value="evType">

                                {{-- Dropzone Upload File Modern --}}
                                <div x-show="evType === 'file'">
                                    <label
                                        for="ev-file-{{ $ind->id }}"
                                        class="flex flex-col items-center justify-center rounded-lg border-2 border-dashed border-slate-300 bg-slate-50/70 px-4 py-6 text-center transition hover:border-[#008B3D] hover:bg-emerald-50/40"
                                    >
                                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-[#008B3D]">
                                            <i class="bx bx-cloud-upload text-2xl" aria-hidden="true"></i>
                                        </span>
                                        <span class="mt-2.5 text-sm font-semibold text-slate-800" x-text="fileName ? fileName : 'Klik untuk memilih berkas dokumen atau gambar'"></span>
                                        <span class="mt-1 text-xs text-slate-500" x-text="fileSize ? 'Ukuran berkas: ' + fileSize : 'Format: PDF, XLSX, DOCX, JPG, PNG (Maks. 10 MB)'"></span>
                                        <input
                                            id="ev-file-{{ $ind->id }}"
                                            name="file"
                                            type="file"
                                            accept=".pdf,.xlsx,.xls,.docx,.doc,.jpg,.jpeg,.png"
                                            class="sr-only"
                                            @change="
                                                const f = $event.target.files[0];
                                                if (f) {
                                                    fileName = f.name;
                                                    fileSize = (f.size / 1024 / 1024 >= 1) ? (f.size / 1024 / 1024).toFixed(2) + ' MB' : Math.round(f.size / 1024) + ' KB';
                                                } else {
                                                    fileName = '';
                                                    fileSize = '';
                                                }
                                            "
                                        >
                                    </label>
                                </div>

                                {{-- Input Link Eksternal --}}
                                <div x-show="evType === 'link'" x-cloak>
                                    <label class="block text-xs font-semibold text-slate-700">URL Dokumen Eksternal</label>
                                    <input name="external_url" type="url" placeholder="https://drive.google.com/file/d/..." class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                                    <p class="mt-1 text-[11px] text-slate-500">Pastikan akses tautan Google Drive sudah dibuka untuk Auditor / LPM.</p>
                                </div>
                            </div>
                        </div>

                        {{-- Footer Modal: Tombol Simpan sejajar di samping Tutup --}}
                        <div class="flex items-center justify-end gap-2.5 border-t border-slate-200 bg-slate-50 px-6 py-3.5">
                            <button type="button" @click="showForm = false" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                Tutup
                            </button>
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-[#008B3D] px-5 py-2.5 text-xs font-bold text-white hover:bg-[#007031]">
                                <i class="bx bx-save text-base leading-none" aria-hidden="true"></i>
                                <span>Simpan Capaian &amp; Eviden</span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div class="rounded-md border border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
            Belum ada indikator yang dibebankan ke unit ini pada periode aktif.
        </div>
    @endforelse
</div>

@if($indicators instanceof \Illuminate\Pagination\LengthAwarePaginator && $indicators->hasPages())
    <div class="mt-5 rounded-md border border-slate-200 bg-white px-4 py-3">
        {{ $indicators->links() }}
    </div>
@endif
@endsection
