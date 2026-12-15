@extends('layouts.app')

@section('title', 'Beranda Mutu')
@section('breadcrumb', 'BERANDA MUTU')

@section('content')
    {{-- Header Halaman Standar STIKesMu --}}
    <div class="flex flex-col justify-between gap-4 border-b-2 border-[#008B3D] pb-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-medium text-slate-500">STIKESMU &rsaquo; e-SPMI &rsaquo; Beranda Mutu</p>
            <div class="mt-1 flex items-center gap-3">
                <span class="h-7 w-1.5 rounded-full bg-[#13522D]" aria-hidden="true"></span>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Beranda Mutu (Dashboard e-SPMI)</h1>
            </div>
            <p class="mt-1 text-sm text-slate-600">
                Pemantauan real-time ketercapaian standar SN-Dikti, progres kelengkapan eviden, dan status temuan AMI
                @if($period)
                    pada periode <strong>{{ $period->name }}</strong>.
                @endif
            </p>
        </div>

        @if($period)
            <span class="inline-flex w-fit items-center rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-bold text-[#13522D] uppercase">
                Tahap Siklus: {{ ucfirst($period->cycle_stage) }}
            </span>
        @endif
    </div>

    {{-- 4 Kartu KPI Standar STIKesMu --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-md border border-slate-300 bg-white p-5">
            <p class="text-xs font-bold tracking-wider text-slate-500 uppercase">Indikator Standar Aktif</p>
            <p class="mt-2 text-3xl font-bold tabular-nums text-slate-900">{{ $totalIndicators }}</p>
            <div class="my-3 border-t border-slate-200"></div>
            <p class="text-xs text-slate-500">Butir standar SN-Dikti &amp; lampauan pada periode aktif</p>
        </div>

        <div class="rounded-md border border-slate-300 bg-white p-5">
            <p class="text-xs font-bold tracking-wider text-slate-500 uppercase">Ketercapaian Standar</p>
            <p class="mt-2 text-3xl font-bold tabular-nums text-[#008B3D]">{{ $overallAchievementPct }}%</p>
            <div class="my-3 border-t border-slate-200"></div>
            <p class="text-xs text-slate-500">Tercapai ({{ $statusCounts['tercapai'] }}) &amp; Melampaui ({{ $statusCounts['melampaui'] }})</p>
        </div>

        <div class="rounded-md border border-slate-300 bg-white p-5">
            <p class="text-xs font-bold tracking-wider text-slate-500 uppercase">Kelengkapan Eviden</p>
            <p class="mt-2 text-3xl font-bold tabular-nums text-blue-700">{{ $overallEvidencePct }}%</p>
            <div class="my-3 border-t border-slate-200"></div>
            <p class="text-xs text-slate-500">Progres unggah bukti pelaksanaan (file/link)</p>
        </div>

        <div class="rounded-md border border-slate-300 bg-white p-5">
            <p class="text-xs font-bold tracking-wider text-slate-500 uppercase">Temuan Audit Terbuka</p>
            <p class="mt-2 text-3xl font-bold tabular-nums text-red-700">{{ $findingCounts['open'] + $findingCounts['in_progress'] }}</p>
            <div class="my-3 border-t border-slate-200"></div>
            <p class="text-xs text-slate-500">
                Open: {{ $findingCounts['open'] }} | In Progress: {{ $findingCounts['in_progress'] }} | Closed: {{ $findingCounts['closed'] }}
            </p>
        </div>
    </div>

    {{-- Grafik Chart.js --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <div class="rounded-md border border-slate-300 bg-white p-5 lg:col-span-8">
            <h2 class="text-sm font-bold tracking-wide text-slate-800 uppercase">Perbandingan Capaian &amp; Eviden per Unit Kerja</h2>
            <p class="mt-0.5 text-xs text-slate-500">Persentase kelengkapan eviden dan ketercapaian standar AMI per unit/prodi</p>
            <div class="mt-4 h-72">
                <canvas id="unitAchievementChart" aria-label="Grafik perbandingan capaian per unit"></canvas>
            </div>
        </div>

        <div class="rounded-md border border-slate-300 bg-white p-5 lg:col-span-4">
            <h2 class="text-sm font-bold tracking-wide text-slate-800 uppercase">Distribusi Status Ketercapaian</h2>
            <p class="mt-0.5 text-xs text-slate-500">Ringkasan hasil penilaian auditor pada periode aktif</p>
            <div class="mt-4 h-56">
                <canvas id="statusDoughnutChart" aria-label="Grafik distribusi status ketercapaian"></canvas>
            </div>
            <div class="mt-4 grid grid-cols-3 gap-2 border-t border-slate-200 pt-3 text-center text-xs">
                <div class="rounded-lg bg-red-50 p-2">
                    <span class="block font-bold text-red-700">{{ $findingCounts['mayor'] }}</span>
                    <span class="text-[11px] text-red-600">Mayor</span>
                </div>
                <div class="rounded-lg bg-amber-50 p-2">
                    <span class="block font-bold text-amber-700">{{ $findingCounts['minor'] }}</span>
                    <span class="text-[11px] text-amber-600">Minor</span>
                </div>
                <div class="rounded-lg bg-sky-50 p-2">
                    <span class="block font-bold text-sky-700">{{ $findingCounts['observasi'] }}</span>
                    <span class="text-[11px] text-sky-600">Observasi</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Progres per Unit (Header Hijau Standar STIKesMu) --}}
    <div class="mt-6 overflow-hidden rounded-md border border-slate-300 bg-white">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-3.5">
            <h2 class="text-xs font-bold tracking-wider text-slate-800 uppercase">Rekap Progres Pelaksanaan &amp; Ketercapaian Unit</h2>
            <a href="{{ route('reports.index') }}" class="text-xs font-semibold text-[#008B3D] hover:underline">Buka Laporan Lengkap &rsaquo;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#0CA44D] text-xs font-bold tracking-wider text-white uppercase">
                    <tr class="divide-x divide-white/20">
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Program Studi / Unit Kerja</th>
                        <th class="px-4 py-3 text-center">Indikator</th>
                        <th class="px-4 py-3 text-center">Progres Eviden</th>
                        <th class="px-4 py-3 text-center">Ketercapaian AMI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($unitSummaries as $row)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-700">
                                    {{ $row['unit']->code }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $row['unit']->name }}</td>
                            <td class="px-4 py-3 text-center tabular-nums text-slate-700">{{ $row['applicable'] }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="font-semibold tabular-nums text-blue-700">{{ $row['evidence_pct'] }}%</span>
                                <span class="text-xs text-slate-500">({{ $row['evidences'] }}/{{ $row['applicable'] }})</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-bold tabular-nums text-[#008B3D]">
                                    {{ $row['achievement_pct'] }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">
                                Belum ada data unit kerja atau periode akademik aktif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const unitData = @json($unitSummaries);
    const statusCounts = @json($statusCounts);

    const barCtx = document.getElementById('unitAchievementChart');
    if (barCtx && window.Chart) {
        new window.Chart(barCtx, {
            type: 'bar',
            data: {
                labels: unitData.map(item => item.unit.code),
                datasets: [
                    {
                        label: 'Kelengkapan Eviden (%)',
                        data: unitData.map(item => item.evidence_pct),
                        backgroundColor: '#2563EB',
                        borderRadius: 6,
                    },
                    {
                        label: 'Ketercapaian AMI (%)',
                        data: unitData.map(item => item.achievement_pct),
                        backgroundColor: '#008B3D',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, max: 100 }
                }
            }
        });
    }

    const donutCtx = document.getElementById('statusDoughnutChart');
    if (donutCtx && window.Chart) {
        new window.Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Melampaui', 'Tercapai', 'Belum Tercapai', 'Belum Dinilai'],
                datasets: [{
                    data: [
                        statusCounts.melampaui,
                        statusCounts.tercapai,
                        statusCounts.belum_tercapai,
                        statusCounts.belum_dinilai
                    ],
                    backgroundColor: ['#2563EB', '#008B3D', '#DC2626', '#CBD5E1'],
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
</script>
@endpush
