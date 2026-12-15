<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | e-SPMI STIKesMu Lhokseumawe</title>
    <link rel="icon" type="image/png" href="{{ asset('LOGO.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $user = auth()->user();
    $roleName = $user->role?->name;
    $roleLabel = match($roleName) {
        'admin_lpm' => 'ADMIN LPM',
        'pimpinan' => 'PIMPINAN',
        'auditor' => 'AUDITOR',
        'auditee' => 'AUDITEE',
        default => 'PENGGUNA',
    };
    $initials = collect(explode(' ', trim($user->name)))->filter()->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
@endphp
<body
    x-data="{
        sidebarOpen: false,
        userMenuOpen: false,
        passwordModalOpen: false,
        clock: '',
        init() {
            const tick = () => {
                const now = new Date();
                this.clock = now.toLocaleTimeString('id-ID', { hour12: false });
            };
            tick();
            setInterval(tick, 1000);
        }
    }"
    @keydown.escape.window="sidebarOpen = false; userMenuOpen = false; passwordModalOpen = false"
    class="min-h-screen bg-slate-50 text-slate-900"
>
    <div class="flex min-h-screen">
        {{-- Mobile Sidebar Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- SIDEBAR KIRI FOREST GREEN STANDAR STIKESMU (#13522D) - STICKY --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 flex h-screen w-[260px] shrink-0 flex-col bg-[#13522D] text-white transition-transform duration-200 lg:sticky lg:top-0 lg:z-30"
        >
            {{-- Header Logo STIKesMu --}}
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <img
                        src="{{ asset('LOGO.png') }}"
                        alt="Logo STIKes Muhammadiyah Lhokseumawe"
                        width="36"
                        height="36"
                        class="h-9 w-9 shrink-0 rounded-full object-contain"
                    >
                    <div class="leading-tight">
                        <span class="block text-sm font-bold tracking-wide text-white">STIKesMu</span>
                        <span class="block text-[10px] font-semibold tracking-widest text-emerald-200 uppercase">e-SPMI Lhokseumawe</span>
                    </div>
                </a>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    aria-label="Tutup sidebar"
                    class="rounded-lg p-1.5 text-emerald-100 hover:bg-white/10 lg:hidden"
                >
                    <i class="bx bx-x text-2xl leading-none" aria-hidden="true"></i>
                </button>
            </div>

            {{-- Navigasi PPEPP dengan Boxicons --}}
            <nav aria-label="Menu utama aplikasi" class="flex-1 space-y-2.5 overflow-y-auto px-4 py-5 text-sm">
                <a
                    href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 rounded-lg px-3.5 py-3 font-medium transition {{ request()->routeIs('dashboard') ? 'bg-[#0D3B20] text-white font-semibold' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}"
                >
                    <i class="bx bx-home-alt text-lg leading-none" aria-hidden="true"></i>
                    <span>Beranda Mutu</span>
                </a>

                {{-- P1: Penetapan --}}
                <div x-data="{ open: {{ request()->routeIs('spmi-documents.*', 'standards.*', 'indicators.*') ? 'true' : 'false' }} }">
                    <button
                        type="button"
                        @click="open = !open"
                        class="flex w-full items-center justify-between rounded-lg px-3.5 py-3 font-medium text-emerald-100 transition hover:bg-white/10 hover:text-white"
                    >
                        <span class="flex items-center gap-3">
                            <i class="bx bx-file text-lg leading-none" aria-hidden="true"></i>
                            <span>P1: Penetapan</span>
                        </span>
                        <i :class="open ? 'rotate-180' : ''" class="bx bx-chevron-down text-lg leading-none transition-transform" aria-hidden="true"></i>
                    </button>
                    <div x-show="open" x-cloak class="mt-2 ml-4 space-y-2 border-l border-white/20 pl-3.5 pb-1">
                        <a href="{{ route('spmi-documents.index') }}" class="block rounded-lg px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('spmi-documents.*') ? 'bg-[#0D3B20] text-white font-semibold' : 'text-emerald-100 hover:bg-white/10' }}">
                            Dokumen Wajib SPMI
                        </a>
                        <a href="{{ route('standards.index') }}" class="block rounded-lg px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('standards.*', 'indicators.*') ? 'bg-[#0D3B20] text-white font-semibold' : 'text-emerald-100 hover:bg-white/10' }}">
                            Master Standar SN-Dikti
                        </a>
                    </div>
                </div>

                {{-- P2: Pelaksanaan --}}
                @if($user->hasRole(['admin_lpm', 'auditee', 'pimpinan']))
                    <a
                        href="{{ route('realizations.index') }}"
                        class="flex items-center gap-3 rounded-lg px-3.5 py-3 font-medium transition {{ request()->routeIs('realizations.*') ? 'bg-[#0D3B20] text-white font-semibold' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}"
                    >
                        <i class="bx bx-cloud-upload text-lg leading-none" aria-hidden="true"></i>
                        <span>P2: Pelaksanaan &amp; Eviden</span>
                    </a>
                @endif

                {{-- E: Evaluasi & AMI --}}
                <div x-data="{ open: {{ request()->routeIs('ami.*') ? 'true' : 'false' }} }">
                    <button
                        type="button"
                        @click="open = !open"
                        class="flex w-full items-center justify-between rounded-lg px-3.5 py-3 font-medium text-emerald-100 transition hover:bg-white/10 hover:text-white"
                    >
                        <span class="flex items-center gap-3">
                            <i class="bx bx-check-shield text-lg leading-none" aria-hidden="true"></i>
                            <span>E: Evaluasi &amp; AMI</span>
                        </span>
                        <i :class="open ? 'rotate-180' : ''" class="bx bx-chevron-down text-lg leading-none transition-transform" aria-hidden="true"></i>
                    </button>
                    <div x-show="open" x-cloak class="mt-2 ml-4 space-y-2 border-l border-white/20 pl-3.5 pb-1">
                        <a href="{{ route('ami.schedules.index') }}" class="block rounded-lg px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('ami.schedules.*') ? 'bg-[#0D3B20] text-white font-semibold' : 'text-emerald-100 hover:bg-white/10' }}">
                            Jadwal &amp; Plotting AMI
                        </a>
                        @if($user->hasRole(['admin_lpm', 'auditee']))
                            <a href="{{ route('ami.self-eval.index') }}" class="block rounded-lg px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('ami.self-eval.*') ? 'bg-[#0D3B20] text-white font-semibold' : 'text-emerald-100 hover:bg-white/10' }}">
                                Evaluasi Diri Prodi/Unit
                            </a>
                        @endif
                        @if($user->hasRole(['admin_lpm', 'auditor']))
                            <a href="{{ route('ami.assessments.index') }}" class="block rounded-lg px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('ami.assessments.*') ? 'bg-[#0D3B20] text-white font-semibold' : 'text-emerald-100 hover:bg-white/10' }}">
                                Penilaian Auditor (AMI)
                            </a>
                        @endif
                    </div>
                </div>

                {{-- P3: Pengendalian --}}
                <a
                    href="{{ route('findings.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3.5 py-3 font-medium transition {{ request()->routeIs('findings.*') ? 'bg-[#0D3B20] text-white font-semibold' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}"
                >
                    <i class="bx bx-error text-lg leading-none" aria-hidden="true"></i>
                    <span>P3: Temuan &amp; RTL</span>
                </a>

                {{-- P4: Peningkatan --}}
                <a
                    href="{{ route('rtm.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3.5 py-3 font-medium transition {{ request()->routeIs('rtm.*') ? 'bg-[#0D3B20] text-white font-semibold' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}"
                >
                    <i class="bx bx-trending-up text-lg leading-none" aria-hidden="true"></i>
                    <span>P4: Arsip RTM &amp; Target</span>
                </a>

                {{-- Laporan & Administrasi --}}
                <div class="mt-4 space-y-2.5 border-t border-white/15 pt-4">
                    <a
                        href="{{ route('reports.index') }}"
                        class="flex items-center gap-3 rounded-lg px-3.5 py-3 font-medium transition {{ request()->routeIs('reports.*') ? 'bg-[#0D3B20] text-white font-semibold' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}"
                    >
                        <i class="bx bx-printer text-lg leading-none" aria-hidden="true"></i>
                        <span>Rekap &amp; Cetak Laporan</span>
                    </a>

                    @if($user->isAdminLpm())
                        <a
                            href="{{ route('admin.index') }}"
                            class="flex items-center gap-3 rounded-lg px-3.5 py-3 font-medium transition {{ request()->routeIs('admin.*') ? 'bg-[#0D3B20] text-white font-semibold' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}"
                        >
                            <i class="bx bx-cog text-lg leading-none" aria-hidden="true"></i>
                            <span>Pengguna, Unit &amp; Periode</span>
                        </a>
                    @endif
                </div>
            </nav>

            {{-- Footer Profil Sidebar --}}
            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#0D3B20] text-white">
                        <i class="bx bx-user text-lg leading-none" aria-hidden="true"></i>
                    </div>
                    <div class="min-w-0 flex-1 leading-tight">
                        <p class="truncate text-xs font-bold text-white">{{ $user->name }}</p>
                        <p class="truncate text-[11px] text-emerald-200">{{ $user->unit?->name ?? $user->role?->display_name }}</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- AREA KONTEN KANAN --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- TOPBAR PUTIH STANDAR STIKESMU --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        aria-label="Buka menu sidebar"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 lg:hidden"
                    >
                        <i class="bx bx-menu text-xl leading-none" aria-hidden="true"></i>
                    </button>

                    <div class="hidden items-center gap-2 text-xs font-semibold tracking-wide text-slate-500 uppercase sm:flex">
                        <span>STIKESMU</span>
                        <span>&rsaquo;</span>
                        <span class="text-[#008B3D]">@yield('breadcrumb', 'BERANDA MUTU')</span>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    @if(isset($allPeriods) && $allPeriods->isNotEmpty())
                        <form method="POST" action="{{ route('period.switch') }}" class="hidden md:block">
                            @csrf
                            <label for="period-switcher" class="sr-only">Pilih Periode Akademik</label>
                            <select
                                id="period-switcher"
                                name="academic_period_id"
                                onchange="this.form.submit()"
                                class="rounded-lg border-slate-200 bg-slate-50 py-1.5 pl-3 pr-8 text-xs font-semibold text-slate-700 focus:border-[#008B3D] focus:ring-[#008B3D]"
                            >
                                @foreach($allPeriods as $p)
                                    <option value="{{ $p->id }}" @selected($currentPeriod && $currentPeriod->id === $p->id)>
                                        {{ $p->code }} ({{ ucfirst($p->cycle_stage) }})
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @endif

                    <div class="hidden items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-mono text-xs text-slate-600 xl:flex">
                        <i class="bx bx-time-five text-sm text-slate-500" aria-hidden="true"></i>
                        <span x-text="clock || '--:--:--'"></span>
                    </div>

                    <span class="hidden rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold tracking-wide text-[#008B3D] uppercase sm:inline-flex">
                        {{ $roleLabel }}
                    </span>

                    <div class="relative">
                        <button
                            type="button"
                            @click="userMenuOpen = !userMenuOpen"
                            class="flex items-center gap-2.5 rounded-lg px-2 py-1.5 text-left transition hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#008B3D]"
                        >
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#13522D] text-white">
                                <i class="bx bx-user text-lg leading-none" aria-hidden="true"></i>
                            </span>
                            <span class="hidden max-w-[170px] truncate text-sm font-semibold text-slate-800 md:block">{{ $user->name }}</span>
                            <i class="bx bx-chevron-down hidden text-lg text-slate-500 md:block" aria-hidden="true"></i>
                        </button>

                        <div
                            x-show="userMenuOpen"
                            x-cloak
                            @click.outside="userMenuOpen = false"
                            class="absolute right-0 mt-2 w-64 rounded-md border border-slate-200 bg-white p-2 shadow-lg"
                        >
                            <div class="border-b border-slate-100 px-3 py-2.5">
                                <p class="truncate text-sm font-bold text-slate-900">{{ $user->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                            </div>
                            <div class="mt-1 space-y-1">
                                <button
                                    type="button"
                                    @click="userMenuOpen = false; passwordModalOpen = true"
                                    class="flex w-full items-center gap-2.5 rounded-md px-3 py-2.5 text-left text-sm font-medium text-slate-700 hover:bg-slate-100"
                                >
                                    <i class="bx bx-key text-lg text-slate-500" aria-hidden="true"></i>
                                    <span>Ubah Password</span>
                                </button>
                                <a href="{{ route('landing') }}" class="flex w-full items-center gap-2.5 rounded-md px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                                    <i class="bx bx-globe text-lg text-slate-500" aria-hidden="true"></i>
                                    <span>Lihat Halaman Publik</span>
                                </a>
                            </div>
                            <div class="mt-1.5 border-t border-slate-100 pt-1.5">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2.5 rounded-md px-3 py-2.5 text-left text-sm font-semibold text-red-700 hover:bg-red-50">
                                        <i class="bx bx-log-out text-lg" aria-hidden="true"></i>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- MAIN CONTENT --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- MODAL UBAH PASSWORD --}}
    <div
        x-show="passwordModalOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="pwd-modal-title"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4 backdrop-blur-sm"
        @click.self="passwordModalOpen = false"
    >
        <div class="w-full max-w-md rounded-md border border-slate-200 bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <h2 id="pwd-modal-title" class="flex items-center gap-2 text-base font-bold text-slate-900">
                    <i class="bx bx-key text-lg text-[#008B3D]" aria-hidden="true"></i>
                    <span>Ubah Password Akun</span>
                </h2>
                <button type="button" @click="passwordModalOpen = false" aria-label="Tutup modal" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">
                    <i class="bx bx-x text-xl leading-none" aria-hidden="true"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('password.update') }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="current_password" class="block text-xs font-bold text-slate-600 uppercase">Password Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                </div>
                <div>
                    <label for="new_password" class="block text-xs font-bold text-slate-600 uppercase">Password Baru (min. 8 karakter)</label>
                    <input id="new_password" name="password" type="password" required minlength="8" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-600 uppercase">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-[#008B3D] focus:ring-[#008B3D]">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="passwordModalOpen = false" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#13522D] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0D3B20]">Simpan Password</button>
                </div>
            </form>
        </div>
    </div>

    {{-- SWEETALERT2 FLASH NOTIFICATIONS --}}
    <script>
        window.addEventListener('load', () => {
            if (!window.Swal) return;

            @if(session('success'))
                window.Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @json(session('success')),
                    confirmButtonColor: '#008B3D',
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true,
                });
            @endif

            @if(session('error'))
                window.Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: @json(session('error')),
                    confirmButtonColor: '#13522D',
                });
            @endif

            @if($errors->any())
                window.Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Gagal',
                    html: `{!! '<ul style="text-align:left;font-size:13px;padding-left:18px;">'.collect($errors->all())->map(fn ($e) => '<li>'.e($e).'</li>')->implode('').'</ul>' !!}`,
                    confirmButtonColor: '#13522D',
                });
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>
