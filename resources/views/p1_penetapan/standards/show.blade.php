@extends('layouts.app')

@section('title', 'Detail Standar: '.$standard->code)
@section('breadcrumb', 'P1 PENETAPAN › DETAIL STANDAR')

@section('content')
<div x-data="{ addIndOpen: false, unitScope: 'all' }">
    <div class="flex flex-col justify-between gap-4 rounded-md border border-slate-300 bg-white p-5 sm:flex-row sm:items-center">
        <div>
            <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-700">{{ $standard->code }}</span>
            <h1 class="mt-2 text-xl font-bold text-slate-900">{{ $standard->name }}</h1>
            <p class="mt-1 text-xs text-slate-600">{{ $standard->category?->name }} | Periode {{ $standard->academicPeriod?->code }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if(auth()->user()->isAdminLpm())
                <button type="button" @click="addIndOpen = true" class="rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold text-white uppercase hover:bg-[#007031]">
                    + Tambah Indikator
                </button>
            @endif
            <a href="{{ route('standards.index') }}" class="rounded-lg bg-red-600 px-4 py-2 text-xs font-bold text-white uppercase hover:bg-red-700">
                &larr; Kembali
            </a>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-md border border-slate-300 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#0CA44D] text-xs font-bold tracking-wider text-white uppercase">
                    <tr class="divide-x divide-white/20">
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Pernyataan &amp; Indikator Kinerja</th>
                        <th class="px-4 py-3 text-center">Target Mutu</th>
                        <th class="px-4 py-3 text-center">Cakupan Unit</th>
                        @if(auth()->user()->isAdminLpm())
                            <th class="px-4 py-3 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($standard->indicators as $ind)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 align-top">
                                <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-700">{{ $ind->code }}</span>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <p class="font-semibold text-slate-900">{{ $ind->statement }}</p>
                                <p class="mt-1 text-xs text-slate-600">Indikator: {{ $ind->indicator_text }}</p>
                            </td>
                            <td class="px-4 py-3 text-center align-top">
                                <span class="inline-flex rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-bold text-[#13522D]">
                                    {{ $ind->target_value }}
                                </span>
                                <span class="mt-1 block text-[11px] text-slate-500">{{ ucfirst($ind->measurement_type) }}</span>
                            </td>
                            <td class="px-4 py-3 text-center align-top text-xs font-medium text-slate-700">
                                @if($ind->unit_scope === 'all')
                                    Semua Unit
                                @elseif($ind->unit_scope === 'prodi_only')
                                    Khusus Program Studi
                                @else
                                    {{ $ind->units->pluck('code')->implode(', ') }}
                                @endif
                            </td>
                            @if(auth()->user()->isAdminLpm())
                                <td class="px-4 py-3 text-center align-top">
                                    <form method="POST" action="{{ route('indicators.destroy', $ind) }}" data-confirm="Butir indikator mutu ini akan dihapus permanen." data-confirm-title="Hapus Indikator?" data-confirm-btn="Ya, Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada butir indikator pada standar ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(auth()->user()->isAdminLpm())
        <div x-show="addIndOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4 backdrop-blur-sm" @click.self="addIndOpen = false" @keydown.escape.window="addIndOpen = false">
            <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-md border border-slate-200 bg-white p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <h2 class="text-base font-bold text-slate-900">Tambah Butir Indikator Mutu</h2>
                    <button type="button" @click="addIndOpen = false" aria-label="Tutup" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">&times;</button>
                </div>
                <form method="POST" action="{{ route('standards.indicators.store', $standard) }}" class="mt-4 space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Kode Butir</label>
                            <input name="code" type="text" required placeholder="{{ $standard->code }}.1" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Target Ketercapaian</label>
                            <input name="target_value" type="text" required placeholder="Contoh: >= 90%" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Metode Ukur</label>
                            <select name="measurement_type" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="kuantitatif">Kuantitatif</option>
                                <option value="kualitatif">Kualitatif</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Pernyataan Standar</label>
                        <textarea name="statement" rows="2" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Indikator Kinerja</label>
                        <textarea name="indicator_text" rows="2" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Satuan (Opsional)</label>
                            <input name="unit_measure" type="text" placeholder="%, Dokumen, IPK" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Cakupan Unit Kerja</label>
                            <select name="unit_scope" x-model="unitScope" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="all">Semua Unit Kerja &amp; Prodi</option>
                                <option value="prodi_only">Khusus Program Studi</option>
                                <option value="specific">Unit Tertentu</option>
                            </select>
                        </div>
                    </div>
                    <div x-show="unitScope === 'specific'" x-cloak>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Pilih Unit Tertentu</label>
                        <div class="mt-2 grid grid-cols-2 gap-2 rounded-lg border border-slate-200 p-3 text-xs">
                            @foreach($units as $u)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="unit_ids[]" value="{{ $u->id }}" class="rounded border-slate-300 text-[#008B3D]">
                                    <span>{{ $u->code }} - {{ $u->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="addIndOpen = false" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Batal</button>
                        <button type="submit" class="rounded-lg bg-[#13522D] px-4 py-2 text-xs font-bold text-white hover:bg-[#0D3B20]">Simpan Indikator</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
