@extends('layouts.app')

@section('title', 'Pengguna, Unit & Periode')
@section('breadcrumb', 'ADMINISTRASI › PENGGUNA, UNIT & PERIODE')

@section('content')
<div x-data="{ tab: 'users' }">
    <div class="flex flex-col justify-between gap-4 border-b-2 border-[#008B3D] pb-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-medium text-slate-500">STIKESMU &rsaquo; Administrasi &rsaquo; Master Sistem</p>
            <div class="mt-1 flex items-center gap-3">
                <span class="h-7 w-1.5 rounded-full bg-[#13522D]" aria-hidden="true"></span>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Manajemen Pengguna, Unit Kerja &amp; Periode</h1>
            </div>
            <p class="mt-1 text-sm text-slate-600">Kelola akun RBAC, struktur Prodi/Unit STIKesMu, serta status tahapan siklus PPEPP (Cycle Lock).</p>
        </div>

        <div class="flex flex-wrap gap-2" role="tablist">
            <button type="button" @click="tab = 'users'" :class="tab === 'users' ? 'bg-[#13522D] text-white' : 'border border-slate-300 bg-white text-slate-700'" class="rounded-lg px-4 py-2 text-xs font-bold">Pengguna ({{ $users->count() }})</button>
            <button type="button" @click="tab = 'units'" :class="tab === 'units' ? 'bg-[#13522D] text-white' : 'border border-slate-300 bg-white text-slate-700'" class="rounded-lg px-4 py-2 text-xs font-bold">Unit Kerja ({{ $units->count() }})</button>
            <button type="button" @click="tab = 'periods'" :class="tab === 'periods' ? 'bg-[#13522D] text-white' : 'border border-slate-300 bg-white text-slate-700'" class="rounded-lg px-4 py-2 text-xs font-bold">Periode Akademik ({{ $periods->count() }})</button>
        </div>
    </div>

    {{-- TAB 1: PENGGUNA --}}
    <div x-show="tab === 'users'" class="mt-6 space-y-6">
        <form method="POST" action="{{ route('admin.users.store') }}" class="rounded-md border border-slate-300 bg-white p-5">
            @csrf
            <h2 class="text-xs font-bold tracking-wider text-slate-800 uppercase">+ Tambah Akun Pengguna Baru</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <input name="name" type="text" required placeholder="Nama Lengkap & Gelar" class="rounded-lg border-slate-300 text-sm">
                <input name="email" type="email" required placeholder="Email (contoh: prodi@stikesmu.ac.id)" class="rounded-lg border-slate-300 text-sm">
                <input name="nidn_nip" type="text" placeholder="NIDN / NIP (opsional)" class="rounded-lg border-slate-300 text-sm">
                <select name="role_id" required class="rounded-lg border-slate-300 text-sm">
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->display_name }}</option>
                    @endforeach
                </select>
                <select name="unit_id" class="rounded-lg border-slate-300 text-sm">
                    <option value="">-- Tanpa Unit Khusus --</option>
                    @foreach($units as $u)
                        <option value="{{ $u->id }}">{{ $u->code }} - {{ $u->name }}</option>
                    @endforeach
                </select>
                <input name="password" type="password" required minlength="8" placeholder="Password Awal (min 8 karakter)" class="rounded-lg border-slate-300 text-sm">
            </div>
            <button type="submit" class="mt-4 rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold text-white hover:bg-[#007031]">Simpan Pengguna</button>
        </form>

        <div class="overflow-hidden rounded-md border border-slate-300 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-[#0CA44D] text-xs font-bold text-white uppercase">
                        <tr class="divide-x divide-white/20">
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Email / NIDN</th>
                            <th class="px-4 py-3 text-center">Peran</th>
                            <th class="px-4 py-3 text-left">Unit Kerja</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($users as $u)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $u->name }}</td>
                                <td class="px-4 py-3 text-xs text-slate-600">{{ $u->email }}<br><span class="font-mono">{{ $u->nidn_nip ?? '-' }}</span></td>
                                <td class="px-4 py-3 text-center"><span class="rounded bg-emerald-50 px-2 py-0.5 text-xs font-bold text-[#13522D]">{{ $u->role?->display_name }}</span></td>
                                <td class="px-4 py-3 text-xs text-slate-700">{{ $u->unit?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                        {{ $u->is_active ? 'AKTIF' : 'NONAKTIF' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 2: UNIT KERJA --}}
    <div x-show="tab === 'units'" x-cloak class="mt-6 space-y-6">
        <form method="POST" action="{{ route('admin.units.store') }}" class="rounded-md border border-slate-300 bg-white p-5">
            @csrf
            <h2 class="text-xs font-bold tracking-wider text-slate-800 uppercase">+ Tambah Program Studi / Unit Kerja</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <input name="code" type="text" required placeholder="Kode (mis. KEB-D3)" class="rounded-lg border-slate-300 text-sm">
                <input name="name" type="text" required placeholder="Nama Unit / Prodi" class="rounded-lg border-slate-300 text-sm lg:col-span-2">
                <select name="type" required class="rounded-lg border-slate-300 text-sm">
                    <option value="prodi">Program Studi</option>
                    <option value="unit">Unit Kerja</option>
                    <option value="lembaga">Lembaga</option>
                </select>
                <input name="head_name" type="text" placeholder="Nama Pimpinan Unit" class="rounded-lg border-slate-300 text-sm">
            </div>
            <button type="submit" class="mt-4 rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold text-white hover:bg-[#007031]">Simpan Unit</button>
        </form>

        <div class="overflow-hidden rounded-md border border-slate-300 bg-white">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#0CA44D] text-xs font-bold text-white uppercase">
                    <tr class="divide-x divide-white/20">
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Nama Unit / Prodi</th>
                        <th class="px-4 py-3 text-center">Jenis</th>
                        <th class="px-4 py-3 text-left">Pimpinan Unit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($units as $u)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs font-bold">{{ $u->code }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $u->name }}</td>
                            <td class="px-4 py-3 text-center text-xs uppercase">{{ $u->type }} {{ $u->level ? '('.$u->level.')' : '' }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $u->head_name ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- TAB 3: PERIODE AKADEMIK & CYCLE LOCK --}}
    <div x-show="tab === 'periods'" x-cloak class="mt-6 space-y-6">
        <form method="POST" action="{{ route('admin.periods.store') }}" class="rounded-md border border-slate-300 bg-white p-5">
            @csrf
            <h2 class="text-xs font-bold tracking-wider text-slate-800 uppercase">+ Tambah Periode Akademik Baru</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <input name="code" type="text" required placeholder="Kode (mis. 2027/2028)" class="rounded-lg border-slate-300 text-sm">
                <input name="name" type="text" required placeholder="Nama Periode" class="rounded-lg border-slate-300 text-sm lg:col-span-2">
                <input name="start_date" type="date" required class="rounded-lg border-slate-300 text-sm">
                <input name="end_date" type="date" required class="rounded-lg border-slate-300 text-sm">
            </div>
            <div class="mt-3 flex flex-wrap items-center gap-4">
                <select name="cycle_stage" class="rounded-lg border-slate-300 text-sm">
                    <option value="draft">Draft (Penetapan)</option>
                    <option value="pelaksanaan">Pelaksanaan</option>
                    <option value="evaluasi">Evaluasi (AMI)</option>
                    <option value="pengendalian">Pengendalian (RTL)</option>
                    <option value="selesai">Selesai (Terkunci / Arsip)</option>
                </select>
                <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-[#008B3D]"> Jadikan Periode Aktif Utama
                </label>
                <button type="submit" class="rounded-lg bg-[#008B3D] px-4 py-2 text-xs font-bold text-white hover:bg-[#007031]">Simpan Periode</button>
            </div>
        </form>

        <div class="overflow-hidden rounded-md border border-slate-300 bg-white">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#0CA44D] text-xs font-bold text-white uppercase">
                    <tr class="divide-x divide-white/20">
                        <th class="px-4 py-3 text-left">Kode &amp; Nama Periode</th>
                        <th class="px-4 py-3 text-center">Rentang Tanggal</th>
                        <th class="px-4 py-3 text-center">Status Aktif</th>
                        <th class="px-4 py-3 text-left">Ubah Tahap Siklus (Cycle Lock)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($periods as $p)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="font-mono text-xs font-bold text-[#13522D]">{{ $p->code }}</span>
                                <p class="text-xs font-semibold text-slate-900">{{ $p->name }}</p>
                            </td>
                            <td class="px-4 py-3 text-center text-xs text-slate-600">{{ $p->start_date->format('d/m/Y') }} - {{ $p->end_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $p->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $p->is_active ? 'AKTIF' : 'NONAKTIF' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.periods.stage', $p) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="cycle_stage" class="rounded-lg border-slate-300 text-xs">
                                        @foreach(['draft', 'pelaksanaan', 'evaluasi', 'pengendalian', 'selesai'] as $st)
                                            <option value="{{ $st }}" @selected($p->cycle_stage === $st)>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                    <label class="flex items-center gap-1 text-xs">
                                        <input type="checkbox" name="set_active" value="1" @checked($p->is_active) class="rounded border-slate-300 text-[#008B3D]"> Aktif
                                    </label>
                                    <button type="submit" class="rounded-lg bg-[#13522D] px-3 py-1.5 text-xs font-bold text-white hover:bg-[#0D3B20]">Update</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
