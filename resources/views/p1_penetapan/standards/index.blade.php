@extends('layouts.app')

@section('title', 'Master Standar SN-Dikti')
@section('breadcrumb', 'P1 PENETAPAN › MASTER STANDAR')

@section('content')
<div x-data="{
    createOpen: false,
    cat: '',
    q: '',
    items: @js($standards->map(fn ($s) => [
        'id' => $s->id,
        'cat' => (string) $s->category_id,
        'search' => strtolower($s->code.' '.$s->name.' '.($s->description ?? '')),
    ])->values()),
    matches(id) {
        const s = this.items.find(i => i.id === id);
        if (!s) return false;
        const okCat = !this.cat || s.cat === this.cat;
        const okQ = !this.q.trim() || s.search.includes(this.q.trim().toLowerCase());
        return okCat && okQ;
    },
    get visibleCount() {
        return this.items.filter(i => this.matches(i.id)).length;
    }
}">
    <div class="flex flex-col justify-between gap-4 border-b-2 border-[#008B3D] pb-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-medium text-slate-500">STIKESMU &rsaquo; P1 Penetapan &rsaquo; Master Standar SN-Dikti</p>
            <div class="mt-1 flex items-center gap-3">
                <span class="h-7 w-1.5 rounded-full bg-[#13522D]" aria-hidden="true"></span>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Master Standar SN-Dikti &amp; Lampauan</h1>
            </div>
            <p class="mt-1 text-sm text-slate-600">
                Pengelolaan rumpun standar Pendidikan (Luaran, Proses, Masukan), Penelitian, PkM, dan Standar Lampauan AIK
                @if($period) untuk periode <strong>{{ $period->code }}</strong>. @endif
            </p>
        </div>

        @if(auth()->user()->isAdminLpm() && $period)
            <button type="button" @click="createOpen = true" class="inline-flex min-h-[42px] items-center justify-center rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold tracking-wide text-white uppercase hover:bg-[#007031]">
                + Tambah Standar Baru
            </button>
        @endif
    </div>

    {{-- Live Search & Instant Filter Rumpun Standar --}}
    <div class="mt-5 flex flex-wrap items-end gap-3 rounded-md border border-slate-200 bg-white p-4">
        <div class="min-w-[200px] flex-1">
            <label for="category_id" class="block text-xs font-bold text-slate-600 uppercase">Rumpun Standar SN-Dikti</label>
            <select id="category_id" x-model="cat" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                <option value="">-- Semua Rumpun Standar --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="min-w-[200px] flex-1">
            <label for="q" class="block text-xs font-bold text-slate-600 uppercase">Cari Nama / Kode Standar (Live Search)</label>
            <input id="q" type="text" x-model="q" placeholder="Ketik kode atau nama standar, hasil langsung tersaring..." class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
        </div>
        <button
            type="button"
            x-show="cat || q"
            x-cloak
            @click="cat = ''; q = ''"
            class="min-h-[38px] rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
        >
            Reset
        </button>
    </div>

    {{-- Grid Kartu Standar (Gaya Manajemen_Bank_Soal.png) --}}
    <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse($standards as $std)
            <article x-show="matches({{ $std->id }})" class="flex flex-col justify-between rounded-md border border-slate-300 bg-white p-5 shadow-sm">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-700">{{ $std->code }}</span>
                        <span class="rounded bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-[#008B3D] uppercase">
                            {{ $std->category?->group_type === 'lampauan' ? 'Lampauan' : 'SN-Dikti' }}
                        </span>
                    </div>
                    <h2 class="mt-3 text-base font-bold text-slate-900">{{ $std->name }}</h2>
                    <p class="mt-1 text-xs font-medium text-[#13522D]">{{ $std->category?->name }}</p>
                    @if($std->description)
                        <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ $std->description }}</p>
                    @endif
                </div>

                <div class="mt-5 flex items-center justify-between gap-2 border-t border-slate-200 pt-4">
                    <a href="{{ route('standards.show', $std) }}" class="inline-flex items-center rounded-lg bg-[#008B3D] px-3.5 py-2 text-xs font-bold text-white hover:bg-[#007031]">
                        Kelola Indikator ({{ $std->indicators_count }})
                    </a>
                    @if(auth()->user()->isAdminLpm())
                        <form method="POST" action="{{ route('standards.destroy', $std) }}" data-confirm="Standar ini beserta seluruh butir indikatornya akan dihapus permanen." data-confirm-title="Hapus Standar?" data-confirm-btn="Ya, Hapus">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-md border border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                Belum ada master standar pada periode ini.
            </div>
        @endforelse
        @if($standards->isNotEmpty())
            <div x-show="visibleCount === 0" x-cloak class="col-span-full rounded-md border border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                Tidak ada standar mutu yang cocok dengan pencarian Anda.
            </div>
        @endif
    </div>

    @if(auth()->user()->isAdminLpm() && $period)
        <div x-show="createOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4 backdrop-blur-sm" @click.self="createOpen = false" @keydown.escape.window="createOpen = false">
            <div class="w-full max-w-lg rounded-md border border-slate-200 bg-white p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <h2 class="text-base font-bold text-slate-900">Tambah Standar Mutu ({{ $period->code }})</h2>
                    <button type="button" @click="createOpen = false" aria-label="Tutup" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">&times;</button>
                </div>
                <form method="POST" action="{{ route('standards.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Rumpun Standar</label>
                        <select name="category_id" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Kode Standar</label>
                        <input name="code" type="text" required placeholder="Contoh: STD-LUARAN-02" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Nama Standar Mutu</label>
                        <input name="name" type="text" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Deskripsi</label>
                        <textarea name="description" rows="3" class="mt-1 block w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="createOpen = false" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Batal</button>
                        <button type="submit" class="rounded-lg bg-[#13522D] px-4 py-2 text-xs font-bold text-white hover:bg-[#0D3B20]">Simpan Standar</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
