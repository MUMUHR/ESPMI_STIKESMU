@extends('layouts.app')

@section('title', 'Evaluasi Diri Prodi/Unit')
@section('breadcrumb', 'E EVALUASI › EVALUASI DIRI')

@section('content')
<div class="flex flex-col justify-between gap-4 border-b-2 border-[#008B3D] pb-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-xs font-medium text-slate-500">STIKESMU &rsaquo; E Evaluasi &rsaquo; Evaluasi Diri Mandiri</p>
        <div class="mt-1 flex items-center gap-3">
            <span class="h-7 w-1.5 rounded-full bg-[#13522D]" aria-hidden="true"></span>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Evaluasi Diri Program Studi / Unit</h1>
        </div>
        <p class="mt-1 text-sm text-slate-600">Penilaian mandiri oleh Auditee terhadap ketercapaian indikator standar sebelum pelaksanaan AMI.</p>
    </div>

    @if(! auth()->user()->isAuditee() && $units->isNotEmpty())
        <form method="GET" class="flex items-center gap-2">
            <label for="unit_id" class="text-xs font-bold text-slate-600 uppercase">Unit:</label>
            <select id="unit_id" name="unit_id" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm">
                @foreach($units as $u)
                    <option value="{{ $u->id }}" @selected($selectedUnit && $selectedUnit->id === $u->id)>{{ $u->code }} - {{ $u->name }}</option>
                @endforeach
            </select>
        </form>
    @endif
</div>

<div class="mt-6 space-y-4">
    @forelse($indicators as $ind)
        @php $real = $realizations->get($ind->id); @endphp
        <div class="rounded-md border border-slate-300 bg-white p-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-700">{{ $ind->code }}</span>
                    <span class="ml-2 text-xs font-semibold text-[#13522D]">Target: {{ $ind->target_value }}</span>
                    <span class="ml-2 text-xs text-slate-500">| Realisasi: {{ $real?->realization_value ?? 'Belum diisi' }} ({{ $real?->evidences_count ?? 0 }} Eviden)</span>
                </div>
                @if($real?->self_eval_status)
                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-[#008B3D] uppercase">
                        {{ str_replace('_', ' ', $real->self_eval_status) }}
                    </span>
                @endif
            </div>

            <p class="mt-2 text-sm font-semibold text-slate-900">{{ $ind->statement }}</p>

            <form method="POST" action="{{ route('ami.self-eval.save', $ind) }}" class="mt-4 grid gap-3 border-t border-slate-200 pt-4 sm:grid-cols-12 sm:items-end">
                @csrf
                <input type="hidden" name="unit_id" value="{{ $selectedUnit->id }}">
                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-slate-600 uppercase">Penilaian Mandiri</label>
                    <select name="self_eval_status" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        <option value="tercapai" @selected($real?->self_eval_status === 'tercapai')>Tercapai</option>
                        <option value="melampaui" @selected($real?->self_eval_status === 'melampaui')>Melampaui</option>
                        <option value="belum_tercapai" @selected($real?->self_eval_status === 'belum_tercapai')>Belum Tercapai</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 uppercase">Skor (0-100)</label>
                    <input name="self_eval_score" type="number" step="0.01" min="0" max="100" value="{{ $real?->self_eval_score }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div class="sm:col-span-5">
                    <label class="block text-xs font-bold text-slate-600 uppercase">Analisis / Kendala</label>
                    <input name="self_eval_notes" type="text" value="{{ $real?->self_eval_notes }}" placeholder="Catatan pendukung atau kendala pemenuhan..." class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="w-full rounded-lg bg-[#13522D] px-3 py-2 text-xs font-bold text-white hover:bg-[#0D3B20]">Simpan</button>
                </div>
            </form>
        </div>
    @empty
        <div class="rounded-md border border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
            Belum ada indikator pada periode aktif untuk unit ini.
        </div>
    @endforelse
</div>
@endsection
