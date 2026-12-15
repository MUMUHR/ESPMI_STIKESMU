@extends('layouts.app')

@section('title', 'Dokumen Wajib SPMI')
@section('breadcrumb', 'P1 PENETAPAN › DOKUMEN WAJIB SPMI')

@section('content')
<div x-data="{
    createOpen: false,
    storageType: 'file',
    q: '',
    cat: '',
    year: '',
    docs: @js($documents->map(fn ($d) => [
        'id' => $d->id,
        'search' => strtolower($d->code.' '.$d->title.' '.($d->description ?? '')),
        'category' => $d->category,
        'year' => (string) $d->effective_year,
    ])->values()),
    matches(id) {
        const d = this.docs.find(item => item.id === id);
        if (!d) return false;
        const okQ = !this.q.trim() || d.search.includes(this.q.trim().toLowerCase());
        const okCat = !this.cat || d.category === this.cat;
        const okYear = !this.year || d.year === this.year;
        return okQ && okCat && okYear;
    },
    get visibleCount() {
        return this.docs.filter(d => this.matches(d.id)).length;
    },
    resetFilters() {
        this.q = '';
        this.cat = '';
        this.year = '';
    }
}">
    <div class="flex flex-col justify-between gap-4 border-b-2 border-[#008B3D] pb-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-medium text-slate-500">STIKESMU &rsaquo; P1 Penetapan &rsaquo; Dokumen Wajib SPMI</p>
            <div class="mt-1 flex items-center gap-3">
                <span class="h-7 w-1.5 rounded-full bg-[#13522D]" aria-hidden="true"></span>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Repositori 4 Dokumen Wajib SPMI</h1>
            </div>
            <p class="mt-1 text-sm text-slate-600">Dokumen Kebijakan, Manual PPEPP, Standar SPMI, dan Formulir Mutu sesuai Permendikbudristek No. 53/2023.</p>
        </div>

        @if(auth()->user()->isAdminLpm())
            <button type="button" @click="createOpen = true" class="inline-flex min-h-[42px] items-center justify-center rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold tracking-wide text-white uppercase hover:bg-[#007031]">
                + Unggah Dokumen SPMI
            </button>
        @endif
    </div>

    {{-- 4 Ringkasan Kategori (Klik langsung filter tanpa refresh) --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach(['kebijakan' => 'Kebijakan SPMI', 'manual' => 'Manual PPEPP', 'standar' => 'Standar SPMI', 'formulir' => 'Formulir Mutu'] as $key => $label)
            <button
                type="button"
                @click="cat = (cat === '{{ $key }}' ? '' : '{{ $key }}')"
                :class="cat === '{{ $key }}' ? 'border-[#008B3D] bg-emerald-50/70 ring-1 ring-[#008B3D]' : 'border-slate-300 bg-white hover:border-[#008B3D]'"
                class="rounded-md border p-4 text-left transition"
            >
                <p class="text-xs font-bold tracking-wider text-slate-500 uppercase">{{ $label }}</p>
                <p class="mt-1.5 text-2xl font-bold tabular-nums text-slate-900">{{ $counts[$key] ?? 0 }}</p>
                <p class="mt-1 text-xs text-[#008B3D]" x-text="cat === '{{ $key }}' ? 'Filter aktif (klik untuk tampilkan semua)' : 'Klik untuk filter kategori'"></p>
            </button>
        @endforeach
    </div>

    {{-- Live Search & Instant Filter Bar (Tanpa tombol submit / tanpa refresh) --}}
    <div class="mt-5 flex flex-wrap items-end gap-3 rounded-md border border-slate-200 bg-white p-4">
        <div class="min-w-[160px] flex-1">
            <label for="q" class="block text-xs font-bold text-slate-600 uppercase">Cari Judul / Kode (Live Search)</label>
            <input id="q" type="text" x-model="q" placeholder="Ketik kode atau judul dokumen, hasil langsung tersaring..." class="mt-1 block w-full p-3 rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
        </div>
        <div class="w-44">
            <label for="category" class="block text-xs font-bold text-slate-600 uppercase">Kategori</label>
            <select id="category" x-model="cat" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                <option value="">Semua Kategori</option>
                <option value="kebijakan">Kebijakan</option>
                <option value="manual">Manual PPEPP</option>
                <option value="standar">Standar</option>
                <option value="formulir">Formulir</option>
            </select>
        </div>
        <div class="w-36">
            <label for="year" class="block text-xs font-bold text-slate-600 uppercase">Tahun</label>
            <select id="year" x-model="year" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                <option value="">Semua</option>
                @foreach($years as $y)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <button
            type="button"
            x-show="q || cat || year"
            x-cloak
            @click="resetFilters()"
            class="min-h-[38px] rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
        >
            Reset
        </button>
    </div>

    {{-- Tabel Dokumen --}}
    <div class="mt-5 overflow-hidden rounded-md border border-slate-300 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#0CA44D] text-xs font-bold tracking-wider text-white uppercase">
                    <tr class="divide-x divide-white/20">
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Judul Dokumen</th>
                        <th class="px-4 py-3 text-center">Kategori</th>
                        <th class="px-4 py-3 text-center">Versi / Tahun</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($documents as $doc)
                        <tr x-show="matches({{ $doc->id }})" class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-700">{{ $doc->code }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $doc->title }}</p>
                                @if($doc->description)
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $doc->description }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="rounded bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-[#13522D] uppercase">{{ $doc->category }}</span>
                            </td>
                            <td class="px-4 py-3 text-center text-xs font-medium text-slate-700">v{{ $doc->version }} / {{ $doc->effective_year }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $doc->status === 'berlaku' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ ucfirst($doc->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('spmi-documents.download', $doc) }}" @if($doc->storage_type === 'link') target="_blank" rel="noopener noreferrer" @endif class="rounded-lg bg-[#008B3D] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#007031]">
                                        {{ $doc->storage_type === 'link' ? 'Buka Link' : 'Unduh' }}
                                    </a>
                                    @if(auth()->user()->isAdminLpm())
                                        <form method="POST" action="{{ route('spmi-documents.destroy', $doc) }}" data-confirm="Dokumen SPMI ini akan dihapus permanen." data-confirm-title="Hapus Dokumen?" data-confirm-btn="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada dokumen SPMI yang diunggah.</td>
                        </tr>
                    @endforelse
                    @if($documents->isNotEmpty())
                        <tr x-show="visibleCount === 0" x-cloak>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada dokumen SPMI yang cocok dengan pencarian Anda.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Unggah Dokumen (Admin/LPM) --}}
    @if(auth()->user()->isAdminLpm())
        <div x-show="createOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4 backdrop-blur-sm" @click.self="createOpen = false" @keydown.escape.window="createOpen = false">
            <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-md border border-slate-200 bg-white p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <h2 class="text-base font-bold text-slate-900">Unggah Dokumen Wajib SPMI</h2>
                    <button type="button" @click="createOpen = false" aria-label="Tutup" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">&times;</button>
                </div>
                <form method="POST" action="{{ route('spmi-documents.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Kode Dokumen</label>
                            <input name="code" type="text" required placeholder="SPMI-KEB-02" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Kategori Wajib</label>
                            <select name="category" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                                <option value="kebijakan">Kebijakan SPMI</option>
                                <option value="manual">Manual / Pedoman PPEPP</option>
                                <option value="standar">Standar SPMI</option>
                                <option value="formulir">Formulir Mutu</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Judul Dokumen</label>
                        <input name="title" type="text" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Versi</label>
                            <input name="version" type="text" value="1.0" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Tahun Berlaku</label>
                            <input name="effective_year" type="number" value="{{ date('Y') }}" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase">Status</label>
                            <select name="status" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="berlaku">Berlaku</option>
                                <option value="kedaluwarsa">Kedaluwarsa</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Metode Lampiran</label>
                        <div class="mt-1 flex gap-4 text-sm">
                            <label class="flex items-center gap-2"><input type="radio" name="storage_type" value="file" x-model="storageType" class="text-[#008B3D]"> Upload File (PDF/DOCX/XLSX, maks 10MB)</label>
                            <label class="flex items-center gap-2"><input type="radio" name="storage_type" value="link" x-model="storageType" class="text-[#008B3D]"> Tautan Google Drive</label>
                        </div>
                    </div>
                    <div x-show="storageType === 'file'">
                        <label class="block text-xs font-bold text-slate-600 uppercase">Pilih Berkas</label>
                        <input name="file" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx" class="mt-1 block w-full text-sm">
                    </div>
                    <div x-show="storageType === 'link'" x-cloak>
                        <label class="block text-xs font-bold text-slate-600 uppercase">URL Dokumen Eksternal</label>
                        <input name="external_url" type="url" placeholder="https://drive.google.com/..." class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase">Deskripsi Singkat</label>
                        <textarea name="description" rows="2" class="mt-1 block w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="createOpen = false" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Batal</button>
                        <button type="submit" class="rounded-lg bg-[#13522D] px-4 py-2 text-xs font-bold text-white hover:bg-[#0D3B20]">Simpan Dokumen</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
