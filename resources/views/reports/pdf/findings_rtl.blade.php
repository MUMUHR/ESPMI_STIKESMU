@extends('reports.pdf.layout')

@section('title', 'Daftar Temuan Audit & RTL')

@section('content')
    <div class="doc-title">Daftar Temuan Audit Mutu Internal (KTS / Observasi) &amp; Status RTL</div>
    <div class="meta">
        <strong>Periode Akademik:</strong> {{ $period?->name ?? '-' }} |
        <strong>Unit Kerja:</strong> {{ $unit?->name ?? 'Semua Unit' }} |
        <strong>Dicetak:</strong> {{ now()->format('d/m/Y H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Unit</th>
                <th>Klasifikasi</th>
                <th>Uraian Ketidaksesuaian</th>
                <th>Akar Masalah &amp; Rencana Perbaikan (RTL)</th>
                <th>PIC &amp; Tenggat</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($findings as $f)
                <tr>
                    <td>{{ $f->finding_code }}</td>
                    <td>{{ $f->assessment?->auditSchedule?->unit?->code }}</td>
                    <td>{{ strtoupper($f->classification) }}</td>
                    <td>{{ $f->description }}</td>
                    <td>
                        <strong>Akar:</strong> {{ $f->followUpPlan?->root_cause ?? '-' }}<br>
                        <strong>RTL:</strong> {{ $f->followUpPlan?->action_plan ?? '-' }}
                    </td>
                    <td>
                        {{ $f->followUpPlan?->pic_name ?? '-' }}<br>
                        {{ $f->followUpPlan?->due_date?->format('d/m/Y') ?? '-' }}
                    </td>
                    <td>{{ strtoupper(str_replace('_', ' ', $f->status)) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;">Tidak ada temuan audit pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
