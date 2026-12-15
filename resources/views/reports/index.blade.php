@extends('layouts.app')

@section('title', 'Rekap & Cetak Laporan')
@section('breadcrumb', 'LAPORAN MUTU › REKAP & CETAK')

@section('content')
<div x-data="{ exportModalOpen: false }">
    <div class="flex flex-col justify-between gap-4 border-b-2 border-[#008B3D] pb-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-medium text-slate-500">STIKESMU &rsaquo; Laporan Mutu &rsaquo; Rekap &amp; Cetak Berkas</p>
            <div class="mt-1 flex items-center gap-3">
                <span class="h-7 w-1.5 rounded-full bg-[#13522D]" aria-hidden="true"></span>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Cetak &amp; Rekap Laporan Mutu</h1>
            </div>
            <p class="mt-1 text-sm text-slate-600">Cetak dokumen resmi AMI, Berita Acara, daftar temuan ke PDF, atau unduh rekap Excel (.xlsx) untuk akreditasi LAM-PTKes.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <button type="button" @click="exportModalOpen = true" class="inline-flex min-h-[42px] items-center justify-center rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold text-white hover:bg-[#007031]">
                Cetak &amp; Export Berkas
            </button>
            <a href="{{ route('reports.excel.achievement', ['unit_id' => $selectedUnitId]) }}" class="inline-flex min-h-[42px] items-center justify-center rounded-lg border border-[#008B3D] bg-white px-4 py-2 text-xs font-bold text-[#008B3D] hover:bg-emerald-50">
                Ekspor Excel (.xlsx)
            </a>
        </div>
    </div>

    {{-- Filter Unit --}}
    @if(! auth()->user()->isAuditee())
        <form method="GET" class="mt-5 flex flex-wrap items-end gap-3 rounded-md border border-slate-200 bg-white p-4">
            <div class="min-w-[240px] flex-1">
                <label for="unit_id" class="block text-xs font-bold text-slate-600 uppercase">Filter Program Studi / Unit Kerja</label>
                <select id="unit_id" name="unit_id" onchange="this.form.submit()" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                    <option value="">-- Semua Program Studi &amp; Unit Kerja --</option>
                    @foreach($units as $u)
                        <option value="{{ $u->id }}" @selected($selectedUnitId === $u->id)>{{ $u->code }} - {{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    @endif

    {{-- Tabel Rekap Capaian --}}
    <div class="mt-6 overflow-hidden rounded-md border border-slate-300 bg-white">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-3.5">
            <h2 class="text-xs font-bold tracking-wider text-slate-800 uppercase">Rekapitulasi Capaian Standar &amp; Hasil AMI</h2>
            <span class="text-xs text-slate-500">Total baris: {{ $realizations->count() }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#0CA44D] text-xs font-bold tracking-wider text-white uppercase">
                    <tr class="divide-x divide-white/20">
                        <th class="px-4 py-3 text-left">Unit</th>
                        <th class="px-4 py-3 text-left">Kode &amp; Indikator</th>
                        <th class="px-4 py-3 text-center">Target</th>
                        <th class="px-4 py-3 text-center">Realisasi</th>
                        <th class="px-4 py-3 text-center">Eviden</th>
                        <th class="px-4 py-3 text-center">Status AMI</th>
                        <th class="px-4 py-3 text-center">Skor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($realizations as $r)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-xs font-bold text-slate-800">{{ $r->unit?->code }}</td>
                            <td class="px-4 py-3">
                                <span class="font-mono text-xs font-semibold text-[#13522D]">{{ $r->indicator?->code }}</span>
                                <p class="text-xs text-slate-700">{{ \Illuminate\Support\Str::limit($r->indicator?->indicator_text, 90) }}</p>
                            </td>
                            <td class="px-4 py-3 text-center text-xs font-medium">{{ $r->indicator?->target_value }}</td>
                            <td class="px-4 py-3 text-center text-xs">{{ $r->realization_value ?? '-' }}</td>
                            <td class="px-4 py-3 text-center text-xs font-semibold">{{ $r->evidences_count }}</td>
                            <td class="px-4 py-3 text-center">
                                @php $st = $r->assessment?->achievement_status; @endphp
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase {{ $st === 'melampaui' ? 'bg-blue-50 text-blue-700' : ($st === 'tercapai' ? 'bg-emerald-50 text-emerald-700' : ($st === 'belum_tercapai' ? 'bg-red-50 text-red-700' : 'bg-slate-100 text-slate-600')) }}">
                                    {{ $st ? str_replace('_', ' ', $st) : 'Belum Dinilai' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center font-mono text-xs font-bold">{{ $r->assessment?->audit_score ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada data realisasi capaian pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL CETAK & EKSPOR BERKAS ADMINISTRASI MUTU (Gaya Cetak_Nilai.png) --}}
    <div x-show="exportModalOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4 backdrop-blur-sm" @click.self="exportModalOpen = false" @keydown.escape.window="exportModalOpen = false">
        <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-md border border-slate-200 bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Cetak &amp; Ekspor Berkas Administrasi Mutu</h2>
                    <p class="text-xs text-slate-500">Periode Aktif: {{ $period?->name ?? '-' }}</p>
                </div>
                <button type="button" @click="exportModalOpen = false" aria-label="Tutup" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">&times;</button>
            </div>

            <div class="mt-4 overflow-hidden rounded-md border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-[#0CA44D] text-xs font-bold text-white uppercase">
                        <tr class="divide-x divide-white/20">
                            <th class="px-3 py-2.5 text-center">No</th>
                            <th class="px-3 py-2.5 text-left">Dokumen Administrasi Mutu</th>
                            <th class="px-3 py-2.5 text-left">Fungsi &amp; Kegunaan</th>
                            <th class="px-3 py-2.5 text-center">Format</th>
                            <th class="px-3 py-2.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white text-xs">
                        <tr>
                            <td class="px-3 py-3 text-center font-bold">1</td>
                            <td class="px-3 py-3 font-bold text-slate-900">Rekap Ketercapaian Standar</td>
                            <td class="px-3 py-3 text-slate-600">Laporan resmi capaian standar SN-Dikti &amp; hasil penilaian AMI ber-kop STIKesMu</td>
                            <td class="px-3 py-3 text-center"><span class="rounded bg-red-50 px-2 py-0.5 font-semibold text-red-700">PDF / Print</span></td>
                            <td class="px-3 py-3 text-center"><a href="{{ route('reports.pdf.achievement', ['unit_id' => $selectedUnitId]) }}" target="_blank" class="inline-block rounded-lg bg-[#008B3D] px-3 py-1.5 font-bold text-white hover:bg-[#007031]">Cetak PDF</a></td>
                        </tr>
                        <tr>
                            <td class="px-3 py-3 text-center font-bold">2</td>
                            <td class="px-3 py-3 font-bold text-slate-900">Daftar Temuan (KTS/OB) &amp; RTL</td>
                            <td class="px-3 py-3 text-slate-600">Rekap temuan ketidaksesuaian, akar masalah, rencana perbaikan, dan status Closed</td>
                            <td class="px-3 py-3 text-center"><span class="rounded bg-red-50 px-2 py-0.5 font-semibold text-red-700">PDF / Print</span></td>
                            <td class="px-3 py-3 text-center"><a href="{{ route('reports.pdf.findings', ['unit_id' => $selectedUnitId]) }}" target="_blank" class="inline-block rounded-lg bg-[#008B3D] px-3 py-1.5 font-bold text-white hover:bg-[#007031]">Cetak Temuan</a></td>
                        </tr>
                        @foreach($schedules->take(3) as $idx => $sch)
                            <tr>
                                <td class="px-3 py-3 text-center font-bold">{{ $idx + 3 }}</td>
                                <td class="px-3 py-3 font-bold text-slate-900">Berita Acara AMI ({{ $sch->unit->code }})</td>
                                <td class="px-3 py-3 text-slate-600">Lembar pengesahan resmi hasil AMI unit {{ $sch->unit->name }} siap tanda tangan basah</td>
                                <td class="px-3 py-3 text-center"><span class="rounded bg-red-50 px-2 py-0.5 font-semibold text-red-700">PDF / Print</span></td>
                                <td class="px-3 py-3 text-center"><a href="{{ route('reports.pdf.berita-acara', $sch) }}" target="_blank" class="inline-block rounded-lg bg-[#008B3D] px-3 py-1.5 font-bold text-white hover:bg-[#007031]">Cetak BA</a></td>
                            </tr>
                        @endforeach
                        <tr>
                            <td class="px-3 py-3 text-center font-bold">X1</td>
                            <td class="px-3 py-3 font-bold text-slate-900">Master Rekap Capaian (Excel)</td>
                            <td class="px-3 py-3 text-slate-600">Data mentah capaian standar &amp; eviden siap olah untuk akreditasi LAM-PTKes</td>
                            <td class="px-3 py-3 text-center"><span class="rounded bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">.XLSX</span></td>
                            <td class="px-3 py-3 text-center"><a href="{{ route('reports.excel.achievement', ['unit_id' => $selectedUnitId]) }}" class="inline-block rounded-lg bg-[#13522D] px-3 py-1.5 font-bold text-white hover:bg-[#0D3B20]">Unduh Excel</a></td>
                        </tr>
                        <tr>
                            <td class="px-3 py-3 text-center font-bold">X2</td>
                            <td class="px-3 py-3 font-bold text-slate-900">Master Temuan &amp; RTL (Excel)</td>
                            <td class="px-3 py-3 text-slate-600">Daftar temuan KTS/OB beserta progres tindak lanjut seluruh unit kerja</td>
                            <td class="px-3 py-3 text-center"><span class="rounded bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">.XLSX</span></td>
                            <td class="px-3 py-3 text-center"><a href="{{ route('reports.excel.findings', ['unit_id' => $selectedUnitId]) }}" class="inline-block rounded-lg bg-[#13522D] px-3 py-1.5 font-bold text-white hover:bg-[#0D3B20]">Unduh Excel</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="button" @click="exportModalOpen = false" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Tutup Window
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
