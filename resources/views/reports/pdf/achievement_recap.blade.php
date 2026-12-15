@extends('reports.pdf.layout')

@section('title', 'Rekap Ketercapaian Standar SPMI')

@section('content')
    <div class="doc-title">Rekapitulasi Ketercapaian Standar Mutu SN-Dikti</div>
    <div class="meta">
        <strong>Periode Akademik:</strong> {{ $period?->name ?? '-' }} ({{ $period?->code ?? '-' }}) |
        <strong>Unit Kerja:</strong> {{ $unit?->name ?? 'Semua Program Studi & Unit Kerja' }} |
        <strong>Dicetak:</strong> {{ now()->format('d/m/Y H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Unit</th>
                <th>Kode</th>
                <th>Indikator Kinerja</th>
                <th>Target</th>
                <th>Realisasi</th>
                <th>Eviden</th>
                <th>Status AMI</th>
                <th>Skor</th>
            </tr>
        </thead>
        <tbody>
            @forelse($realizations as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $r->unit?->code }}</td>
                    <td>{{ $r->indicator?->code }}</td>
                    <td>{{ $r->indicator?->indicator_text }}</td>
                    <td>{{ $r->indicator?->target_value }}</td>
                    <td>{{ $r->realization_value ?? '-' }}</td>
                    <td>{{ $r->evidences_count }}</td>
                    <td>{{ strtoupper(str_replace('_', ' ', $r->assessment?->achievement_status ?? 'belum_dinilai')) }}</td>
                    <td>{{ $r->assessment?->audit_score ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center;">Belum ada data capaian pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
