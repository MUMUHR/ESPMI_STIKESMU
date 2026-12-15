@extends('layouts.app')

@section('title', 'Jadwal & Plotting AMI')
@section('breadcrumb', 'E EVALUASI › JADWAL & PLOTTING AMI')

@section('content')
<div x-data="{ createOpen: false }">
    <div class="flex flex-col justify-between gap-4 border-b-2 border-[#008B3D] pb-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-medium text-slate-500">STIKESMU &rsaquo; E Evaluasi &rsaquo; Jadwal &amp; Plotting AMI</p>
            <div class="mt-1 flex items-center gap-3">
                <span class="h-7 w-1.5 rounded-full bg-[#13522D]" aria-hidden="true"></span>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Jadwal &amp; Plotting Tim Auditor AMI</h1>
            </div>
            <p class="mt-1 text-sm text-slate-600">Pengaturan jadwal pelaksanaan Audit Mutu Internal serta penugasan Ketua dan Anggota Tim Auditor per unit kerja.</p>
        </div>

        @if(auth()->user()->isAdminLpm() && $period)
            <button type="button" @click="createOpen = true" class="inline-flex min-h-[42px] items-center justify-center rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold tracking-wide text-white uppercase hover:bg-[#007031]">
                + Buat Jadwal AMI
            </button>
        @endif
    </div>

    <div class="mt-6 overflow-hidden rounded-md border border-slate-300 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#0CA44D] text-xs font-bold tracking-wider text-white uppercase">
                    <tr class="divide-x divide-white/20">
                        <th class="px-4 py-3 text-left">Unit / Prodi (Auditee)</th>
                        <th class="px-4 py-3 text-center">Tanggal AMI</th>
                        <th class="px-4 py-3 text-center">Metode / Lokasi</th>
                        <th class="px-4 py-3 text-left">Tim Auditor</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($schedules as $sch)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-semibold text-slate-900">
                                <span class="mr-1.5 rounded border border-slate-200 bg-slate-100 px-1.5 py-0.5 font-mono text-xs">{{ $sch->unit->code }}</span>
                                {{ $sch->unit->name }}
                            </td>
                            <td class="px-4 py-3 text-center text-xs font-medium text-slate-700">
                                {{ $sch->audit_start_date->format('d/m/Y') }} - {{ $sch->audit_end_date->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 text-center text-xs text-slate-700">
                                <span class="font-semibold uppercase">{{ $sch->method }}</span>
                                @if($sch->location)
                                    <span class="block text-slate-500">{{ $sch->location }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-700">
                                @foreach($sch->auditors as $aud)
                                    <div>
                                        <span class="font-bold text-[#13522D]">{{ $aud->pivot->role_in_team === 'ketua' ? '[Ketua]' : '[Anggota]' }}</span>
                                        {{ $aud->name }}
                                    </div>
                                @endforeach
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $sch->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($sch->status === 'in_progress' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-700') }}">
                                    {{ strtoupper(str_replace('_', ' ', $sch->status)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex flex-wrap items-center justify-center gap-2">
                                    @if(auth()->user()->hasRole(['admin_lpm', 'auditor']))
                                        <a href="{{ route('ami.assessments.show', $sch) }}" class="rounded-lg bg-[#008B3D] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#007031]">Periksa AMI</a>
                                    @endif
                                    <a href="{{ route('reports.pdf.berita-acara', $sch) }}" target="_blank" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Berita Acara PDF</a>
                                    @if(auth()->user()->isAdminLpm())
                                        <form method="POST" action="{{ route('ami.schedules.destroy', $sch) }}" data-confirm="Jadwal AMI ini akan dihapus permanen." data-confirm-title="Hapus Jadwal AMI?" data-confirm-btn="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada jadwal AMI pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(auth()->user()->isAdminLpm() && $period)
        <div x-show="createOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4 backdrop-blur-sm" @click.self="createOpen = false" @keydown.escape.window="createOpen = false">
            <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-md border border-slate-200 bg-white p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <h2 class="text-base font-bold text-slate-900">Buat Jadwal &amp; Plotting Tim AMI</h2>
                    <button type="button" @click="createOpen = false" aria-label="Tutup" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">&times;</button>
                </div>
                <form method="POST" action="{{ route('ami.schedules.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Unit / Program Studi (Auditee)</label>
                        <select name="unit_id" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                            @foreach($units as $u)
                                <option value="{{ $u->id }}">{{ $u->code }} - {{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Tanggal Mulai</label>
                            <input name="audit_start_date" type="date" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Tanggal Selesai</label>
                            <input name="audit_end_date" type="date" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Metode</label>
                            <select name="method" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="luring">Luring (Visitasi Kampus)</option>
                                <option value="daring">Daring (Online)</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Ruangan / Tautan</label>
                            <input name="location" type="text" placeholder="Ruang Rapat LPM / Zoom" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Ketua Tim Auditor</label>
                        <select name="lead_auditor_id" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                            @foreach($auditors as $aud)
                                <option value="{{ $aud->id }}">{{ $aud->name }} ({{ $aud->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Anggota Tim Auditor (Opsional)</label>
                        <div class="mt-1 space-y-1.5 rounded-lg border border-slate-200 p-3 text-xs">
                            @foreach($auditors as $aud)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="member_auditor_ids[]" value="{{ $aud->id }}" class="rounded border-slate-300 text-[#008B3D]">
                                    <span>{{ $aud->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="createOpen = false" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Batal</button>
                        <button type="submit" class="rounded-lg bg-[#13522D] px-4 py-2 text-xs font-bold text-white hover:bg-[#0D3B20]">Simpan Plotting</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
