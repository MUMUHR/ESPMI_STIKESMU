@extends('layouts.app')

@section('title', 'Temuan Audit & RTL')
@section('breadcrumb', 'P3 PENGENDALIAN › TEMUAN & RTL')

@section('content')
<div class="flex flex-col justify-between gap-4 border-b-2 border-[#008B3D] pb-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-xs font-medium text-slate-500">STIKESMU &rsaquo; P3 Pengendalian &rsaquo; Temuan Audit &amp; RTL</p>
        <div class="mt-1 flex items-center gap-3">
            <span class="h-7 w-1.5 rounded-full bg-[#13522D]" aria-hidden="true"></span>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Temuan Audit (KTS/OB) &amp; Rencana Tindak Lanjut</h1>
        </div>
        <p class="mt-1 text-sm text-slate-600">Pengendalian ketidaksesuaian hasil AMI mulai dari pencatatan temuan, pengisian RTL &amp; bukti perbaikan oleh Auditee, hingga verifikasi Closed.</p>
    </div>

    <form method="GET" class="flex flex-wrap items-center gap-2">
        <select name="classification" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-xs font-semibold">
            <option value="">Semua Klasifikasi</option>
            <option value="mayor" @selected(request('classification') === 'mayor')>Mayor</option>
            <option value="minor" @selected(request('classification') === 'minor')>Minor</option>
            <option value="observasi" @selected(request('classification') === 'observasi')>Observasi</option>
        </select>
        <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-xs font-semibold">
            <option value="">Semua Status</option>
            <option value="open" @selected(request('status') === 'open')>Open</option>
            <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
            <option value="closed" @selected(request('status') === 'closed')>Closed</option>
        </select>
    </form>
</div>

<div class="mt-6 space-y-4">
    @forelse($findings as $f)
        @php
            $rtl = $f->followUpPlan;
            $unit = $f->assessment->auditSchedule->unit;
            $classBadge = match($f->classification) {
                'mayor' => 'bg-red-50 text-red-700 border-red-200',
                'minor' => 'bg-amber-50 text-amber-800 border-amber-200',
                default => 'bg-sky-50 text-sky-700 border-sky-200',
            };
            $statusBadge = match($f->status) {
                'closed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'in_progress' => 'bg-amber-50 text-amber-800 border-amber-200',
                default => 'bg-red-50 text-red-700 border-red-200',
            };
        @endphp
        <div x-data="{ rtlOpen: false, verifyOpen: false, proofType: '{{ $rtl?->proof_type ?? 'file' }}' }" class="rounded-md border border-slate-300 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-800">{{ $f->finding_code }}</span>
                        <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-bold uppercase {{ $classBadge }}">{{ $f->classification }}</span>
                        <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-bold uppercase {{ $statusBadge }}">{{ str_replace('_', ' ', $f->status) }}</span>
                        <span class="text-xs font-semibold text-slate-600">{{ $unit->name }} ({{ $f->assessment->realization->indicator->code }})</span>
                    </div>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $f->description }}</p>
                    <p class="mt-1 text-xs text-slate-600"><strong>Rekomendasi Auditor:</strong> {{ $f->recommendation }}</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @if(auth()->user()->hasRole(['auditee', 'admin_lpm']) && $f->status !== 'closed')
                        <button type="button" @click="rtlOpen = !rtlOpen" class="rounded-lg bg-[#008B3D] px-3.5 py-2 text-xs font-bold text-white hover:bg-[#007031]">
                            {{ $rtl ? 'Perbarui RTL & Bukti' : 'Isi RTL & Bukti' }}
                        </button>
                    @endif
                    @if(auth()->user()->hasRole(['auditor', 'admin_lpm']))
                        <button type="button" @click="verifyOpen = !verifyOpen" class="rounded-lg bg-[#13522D] px-3.5 py-2 text-xs font-bold text-white hover:bg-[#0D3B20]">
                            Verifikasi Status
                        </button>
                    @endif
                </div>
            </div>

            @if($rtl)
                <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-4 text-xs space-y-1.5">
                    <p><strong>Akar Masalah:</strong> {{ $rtl->root_cause }}</p>
                    <p><strong>Rencana Perbaikan:</strong> {{ $rtl->action_plan }}</p>
                    <p><strong>PIC:</strong> {{ $rtl->pic_name }} | <strong>Batas Waktu:</strong> {{ $rtl->due_date->format('d/m/Y') }}</p>
                    @if($rtl->proof_type)
                        <p>
                            <strong>Bukti Perbaikan:</strong>
                            <a href="{{ route('findings.rtl.proof', $rtl) }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#008B3D] hover:underline">
                                {{ $rtl->proof_type === 'link' ? 'Buka Tautan Bukti' : 'Unduh Berkas Bukti' }}
                            </a>
                        </p>
                    @endif
                    @if($f->verification_notes)
                        <p class="text-slate-700"><strong>Catatan Verifikator ({{ $f->verifier?->name }}):</strong> {{ $f->verification_notes }}</p>
                    @endif
                </div>
            @endif

            {{-- Form RTL Auditee --}}
            @if(auth()->user()->hasRole(['auditee', 'admin_lpm']) && $f->status !== 'closed')
                <form x-show="rtlOpen" x-cloak method="POST" action="{{ route('findings.rtl.store', $f) }}" enctype="multipart/form-data" class="mt-4 space-y-3 border-t border-slate-200 pt-4">
                    @csrf
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Akar Masalah</label>
                            <textarea name="root_cause" rows="2" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">{{ $rtl?->root_cause }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Rencana Perbaikan</label>
                            <textarea name="action_plan" rows="2" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">{{ $rtl?->action_plan }}</textarea>
                        </div>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Penanggung Jawab (PIC)</label>
                            <input name="pic_name" type="text" required value="{{ $rtl?->pic_name }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Batas Waktu</label>
                            <input name="due_date" type="date" required value="{{ $rtl?->due_date?->format('Y-m-d') }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Tipe Bukti Perbaikan</label>
                            <select name="proof_type" x-model="proofType" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="file">Upload File (PDF/JPG/DOCX)</option>
                                <option value="link">Tautan Google Drive</option>
                            </select>
                        </div>
                    </div>
                    <div x-show="proofType === 'file'">
                        <input name="proof_file" type="file" accept=".pdf,.jpg,.jpeg,.png,.docx,.xlsx" class="block w-full text-xs">
                    </div>
                    <div x-show="proofType === 'link'" x-cloak>
                        <input name="proof_external_url" type="url" value="{{ $rtl?->proof_external_url }}" placeholder="https://drive.google.com/..." class="block w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <button type="submit" class="rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold text-white hover:bg-[#007031]">Simpan RTL &amp; Ajukan Verifikasi</button>
                </form>
            @endif

            {{-- Form Verifikasi Auditor / LPM --}}
            @if(auth()->user()->hasRole(['auditor', 'admin_lpm']))
                <form x-show="verifyOpen" x-cloak method="POST" action="{{ route('findings.verify', $f) }}" class="mt-4 flex flex-wrap items-end gap-3 border-t border-slate-200 pt-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Keputusan Verifikasi</label>
                        <select name="decision" required class="mt-1 rounded-lg border-slate-300 text-sm">
                            <option value="closed">Setujui &amp; Tutup (Closed)</option>
                            <option value="in_progress">Kembalikan untuk Revisi (In Progress)</option>
                        </select>
                    </div>
                    <div class="min-w-[220px] flex-1">
                        <label class="block text-xs font-bold text-slate-600 uppercase">Catatan Verifikasi</label>
                        <input name="verification_notes" type="text" value="{{ $f->verification_notes }}" placeholder="Catatan penutupan atau alasan revisi..." class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <button type="submit" class="rounded-lg bg-[#13522D] px-4 py-2 text-xs font-bold text-white hover:bg-[#0D3B20]">Simpan Verifikasi</button>
                </form>
            @endif
        </div>
    @empty
        <div class="rounded-md border border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
            Belum ada temuan audit pada periode ini.
        </div>
    @endforelse
</div>
@endsection
