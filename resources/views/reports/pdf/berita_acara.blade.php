@extends('reports.pdf.layout')

@section('title', 'Berita Acara Pelaksanaan AMI')

@section('content')
    <div class="doc-title">Berita Acara Pelaksanaan Audit Mutu Internal (AMI)</div>

    <div class="meta">
        Pada hari ini telah dilaksanakan Audit Mutu Internal (AMI) pada unit kerja berikut:<br><br>
        <strong>Periode Akademik:</strong> {{ $schedule->academicPeriod->name }} ({{ $schedule->academicPeriod->code }})<br>
        <strong>Program Studi / Unit (Auditee):</strong> {{ $schedule->unit->name }} ({{ $schedule->unit->code }})<br>
        <strong>Tanggal Pelaksanaan:</strong> {{ $schedule->audit_start_date->format('d/m/Y') }} s.d. {{ $schedule->audit_end_date->format('d/m/Y') }}<br>
        <strong>Metode / Lokasi:</strong> {{ ucfirst($schedule->method) }} {{ $schedule->location ? '('.$schedule->location.')' : '' }}<br>
        <strong>Tim Auditor Internal:</strong>
        @foreach($schedule->auditors as $aud)
            {{ $aud->name }} ({{ ucfirst($aud->pivot->role_in_team) }})@if(! $loop->last), @endif
        @endforeach
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Indikator</th>
                <th>Status Ketercapaian</th>
                <th>Skor</th>
                <th>Catatan / Rekomendasi Auditor</th>
            </tr>
        </thead>
        <tbody>
            @forelse($schedule->assessments as $i => $ass)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $ass->realization?->indicator?->code }}</td>
                    <td>{{ strtoupper(str_replace('_', ' ', $ass->achievement_status)) }}</td>
                    <td>{{ $ass->audit_score ?? '-' }}</td>
                    <td>{{ $ass->recommendation ?: ($ass->visitation_notes ?: $ass->desk_eval_notes ?: '-') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;">Belum ada hasil penilaian indikator tercatat.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="sign-grid">
        <tr>
            <td>
                Pimpinan Unit / Auditee,<br>
                {{ $schedule->unit->name }}
                <div class="sign-space"></div>
                <strong>({{ $schedule->unit->head_name ?: '........................................' }})</strong>
            </td>
            <td>
                Lhokseumawe, {{ now()->format('d/m/Y') }}<br>
                Ketua Tim Auditor Internal,
                <div class="sign-space"></div>
                <strong>({{ $schedule->auditors->firstWhere('pivot.role_in_team', 'ketua')?->name ?? '........................................' }})</strong>
            </td>
        </tr>
    </table>
@endsection
