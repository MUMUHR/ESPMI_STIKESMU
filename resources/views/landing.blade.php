<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>e-SPMI STIKes Muhammadiyah Lhokseumawe | Sistem Penjaminan Mutu Internal</title>
    <link rel="icon" type="image/png" href="{{ asset('LOGO.png') }}">
    <meta name="description" content="Portal resmi Sistem Penjaminan Mutu Internal (e-SPMI) STIKes Muhammadiyah Lhokseumawe berbasis standar SN-Dikti Permendikbudristek No. 53 Tahun 2023 dan siklus PPEPP.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    x-data="{
        mobileMenuOpen: false,
        policyModalOpen: false,
        guideModalOpen: false,
        activeStep: 0,
        galleryPaused: false,
        closeModals() {
            this.policyModalOpen = false;
            this.guideModalOpen = false;
            this.mobileMenuOpen = false;
        }
    }"
    @keydown.escape.window="closeModals()"
    class="min-h-screen overflow-x-hidden bg-slate-50 text-slate-900"
>
    {{-- NAVBAR HIJAU STIKESMU --}}
    <header class="sticky top-0 z-40 border-b border-white/15 bg-[#13522D] text-white shadow-sm">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="#beranda" class="flex items-center gap-3 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                <img
                    src="{{ asset('LOGO.png') }}"
                    alt="Logo STIKes Muhammadiyah Lhokseumawe"
                    width="40"
                    height="40"
                    class="h-10 w-10 shrink-0 rounded-full object-contain"
                >
                <div class="leading-tight">
                    <span class="block text-sm font-bold tracking-wide text-white sm:text-base">STIKes Muhammadiyah</span>
                    <span class="block text-[11px] font-medium tracking-wider text-emerald-100 uppercase">Lhokseumawe</span>
                </div>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 md:flex">
                <a href="#beranda" class="rounded-lg px-3 py-2 text-sm font-medium text-emerald-50 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Beranda</a>
                <a href="#tentang" class="rounded-lg px-3 py-2 text-sm font-medium text-emerald-50 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Tentang e-SPMI</a>
                <a href="#ppepp" class="rounded-lg px-3 py-2 text-sm font-medium text-emerald-50 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Siklus PPEPP</a>
                <a href="#galeri" class="rounded-lg px-3 py-2 text-sm font-medium text-emerald-50 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Galeri</a>
                <a href="#fitur" class="rounded-lg px-3 py-2 text-sm font-medium text-emerald-50 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Fitur</a>
                <a href="#unit-kerja" class="rounded-lg px-3 py-2 text-sm font-medium text-emerald-50 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Unit Kerja</a>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                <a href="{{ route('login') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg bg-white px-5 py-2 text-sm font-semibold text-[#13522D] transition hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#13522D]">
                    Masuk Portal
                </a>
            </div>

            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                :aria-expanded="mobileMenuOpen.toString()"
                aria-controls="mobile-nav"
                aria-label="Buka menu navigasi"
                class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-white/20 text-white transition hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white md:hidden"
            >
                <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- MOBILE NAVIGATION --}}
        <div id="mobile-nav" x-show="mobileMenuOpen" x-transition x-cloak class="border-t border-white/15 bg-[#0D3B20] md:hidden">
            <nav aria-label="Navigasi seluler" class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4">
                <a @click="mobileMenuOpen = false" href="#beranda" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-emerald-50 hover:bg-white/10">Beranda</a>
                <a @click="mobileMenuOpen = false" href="#tentang" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-emerald-50 hover:bg-white/10">Tentang e-SPMI</a>
                <a @click="mobileMenuOpen = false" href="#ppepp" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-emerald-50 hover:bg-white/10">Siklus PPEPP</a>
                <a @click="mobileMenuOpen = false" href="#galeri" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-emerald-50 hover:bg-white/10">Galeri</a>
                <a @click="mobileMenuOpen = false" href="#fitur" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-emerald-50 hover:bg-white/10">Fitur</a>
                <a @click="mobileMenuOpen = false" href="#unit-kerja" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-emerald-50 hover:bg-white/10">Unit Kerja</a>
                <a href="{{ route('login') }}" class="mt-2 flex min-h-[44px] items-center justify-center rounded-lg bg-white px-4 text-sm font-semibold text-[#13522D] hover:bg-emerald-50">
                    Masuk Portal
                </a>
            </nav>
        </div>
    </header>

    <main>
        {{-- HERO SECTION (BACKGROUND GEDUNG STIKESMU + OVERLAY HIJAU SEPERTI WEB PMB) --}}
        <section id="beranda" class="relative isolate overflow-hidden bg-[#13522D] text-white">
            <img
                src="{{ asset('bg_stikes.png') }}"
                alt=""
                width="1920"
                height="1080"
                fetchpriority="high"
                class="pointer-events-none absolute inset-0 -z-20 h-full w-full object-cover object-center"
            >
            <div class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-br from-[#0F5A2F]/90 via-[#157A3F]/85 to-[#0D3B20]/92" aria-hidden="true"></div>

            <div class="mx-auto max-w-4xl px-4 py-20 text-center sm:px-6 lg:px-8 lg:py-28">
                <p class="text-xs font-bold tracking-wider text-emerald-100 uppercase">
                    Lembaga Penjaminan Mutu (LPM) STIKes Muhammadiyah Lhokseumawe
                </p>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl lg:leading-[1.15]">
                    Sistem Penjaminan Mutu Internal
                </h1>
                <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-emerald-50 sm:text-lg">
                    Platform resmi pengelolaan dokumen mutu, pemenuhan standar Permendikbudristek No. 53 Tahun 2023, Audit Mutu Internal (AMI), serta tindak lanjut perbaikan berkelanjutan melalui siklus PPEPP secara terpusat.
                </p>

                <div class="mt-9 flex flex-wrap items-center justify-center gap-4">
                    <button
                        type="button"
                        @click="policyModalOpen = true"
                        class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-lg bg-white px-6 py-3 text-sm font-semibold text-[#13522D] shadow-sm transition hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#13522D]"
                    >
                        <span>Kebijakan SPMI</span>
                    </button>
                    <button
                        type="button"
                        @click="guideModalOpen = true"
                        class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-lg border border-white/80 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#13522D]"
                    >
                        <span>Panduan Aplikasi</span>
                    </button>
                </div>
            </div>
        </section>

        {{-- TENTANG e-SPMI (WARNA HIJAU STIKESMU SEPERTI WEB UTAMA) --}}
        <section id="tentang" class="border-t border-white/15 bg-[#1B8444] py-16 text-white lg:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Tentang STIKes Muhammadiyah Lhokseumawe
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-emerald-50 sm:text-base">
                        Sistem informasi terpadu untuk membangun budaya mutu akademik dan non-akademik yang terukur, transparan, dan terdokumentasi di lingkungan STIKes Muhammadiyah Lhokseumawe.
                    </p>
                </div>

                <div class="mt-12 grid items-center gap-10 lg:grid-cols-12">
                    {{-- Kiri: Foto Kegiatan Kampus --}}
                    <div class="lg:col-span-5">
                        <div class="relative overflow-hidden rounded-2xl border border-white/20 bg-[#13522D] shadow-lg">
                            <img
                                src="{{ asset('about_foto.png') }}"
                                alt="Kegiatan akademik dan penjaminan mutu STIKes Muhammadiyah Lhokseumawe"
                                width="800"
                                height="600"
                                loading="lazy"
                                class="aspect-[4/3] w-full object-cover"
                            >
                        </div>
                    </div>

                    {{-- Kanan: Penjelasan Khusus e-SPMI --}}
                    <div class="lg:col-span-7">
                        <h3 class="text-xl font-bold text-white">Tujuan Pengembangan e-SPMI</h3>
                        <p class="mt-2 text-sm leading-relaxed text-emerald-50 sm:text-base">
                            e-SPMI dirancang khusus untuk mendigitalisasi seluruh tahapan penjaminan mutu internal agar pimpinan, Lembaga Penjaminan Mutu (LPM), auditor internal, dan seluruh program studi bekerja dalam satu repositori yang selaras.
                        </p>

                        <h3 class="mt-7 text-xl font-bold text-white">Ruang Lingkup Mutu yang Dikelola</h3>
                        <ul class="mt-4 space-y-3 text-sm leading-relaxed text-emerald-50 sm:text-base">
                            <li class="flex items-start gap-3">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-200" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span>Repositori terpusat 4 dokumen wajib SPMI (Kebijakan, Manual PPEPP, Standar, dan Formulir) yang mudah diunduh seluruh sivitas.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-200" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span>Pemetaan standar SN-Dikti (Luaran, Proses, Masukan, Penelitian, PkM) serta standar lampauan Al-Islam dan Kemuhammadiyahan (AIK).</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-200" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span>Pelaksanaan Evaluasi Diri dan Audit Mutu Internal (AMI) oleh Tim Auditor secara sistematis, objektif, dan paperless.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-200" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span>Pemantauan temuan audit (Mayor, Minor, Observasi), Rencana Tindak Lanjut (RTL), arsip RTM, serta laporan eksekutif siap cetak.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        {{-- SIKLUS PPEPP (INTERACTIVE STEPPER DESIGN) --}}
        <section id="ppepp" class="border-b border-slate-200 bg-white py-16 lg:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col justify-between gap-4 border-b-2 border-[#008B3D] pb-5 sm:flex-row sm:items-end">
                    <div>
                        <div class="flex items-center gap-3">
            
                            <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Siklus Penjaminan Mutu (PPEPP)</h2>
                        </div>
                        <p class="mt-2 text-sm text-slate-600">Pilih setiap tahapan di bawah untuk melihat peran dan keluaran kerja dalam aplikasi e-SPMI.</p>
                    </div>
                    <span class="text-xs font-semibold tracking-wide text-[#13522D] uppercase">5 Tahap Berkelanjutan</span>
                </div>

                {{-- 5 Step Tabs --}}
                <div role="tablist" aria-label="Tahapan siklus PPEPP" class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-5">
                    @foreach($ppeppSteps as $index => $step)
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(activeStep === {{ $index }}).toString()"
                            @click="activeStep = {{ $index }}"
                            :class="activeStep === {{ $index }}
                                ? 'border-[#008B3D] bg-[#13522D] text-white shadow-sm'
                                : 'border-slate-300 bg-slate-50 text-slate-800 hover:border-[#008B3D] hover:bg-emerald-50'"
                            class="flex min-h-[68px] flex-col items-start justify-center rounded-xl border px-4 py-3 text-left transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#008B3D]"
                        >
                            <span
                                :class="activeStep === {{ $index }} ? 'text-emerald-200' : 'text-[#008B3D]'"
                                class="text-xs font-bold tracking-wider uppercase"
                            >{{ $step['code'] }}</span>
                            <span class="mt-0.5 text-sm font-bold sm:text-base">{{ $step['title'] }}</span>
                        </button>
                    @endforeach
                </div>

                {{-- Active Step Panel --}}
                @foreach($ppeppSteps as $index => $step)
                    <div
                        role="tabpanel"
                        x-show="activeStep === {{ $index }}"
                        x-cloak
                        class="mt-6 rounded-xl border border-slate-300 bg-slate-50 p-6 sm:p-8"
                    >
                        <div class="grid gap-6 lg:grid-cols-12 lg:items-center">
                            <div class="lg:col-span-7">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="inline-flex items-center rounded-md bg-[#13522D] px-3 py-1 text-xs font-bold text-white">{{ $step['code'] }}</span>
                                    <h3 class="text-xl font-bold text-slate-900">Tahap {{ $step['title'] }}</h3>
                                    <span class="rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                        Pelaksana: {{ $step['actor'] }}
                                    </span>
                                </div>
                                <p class="mt-4 text-sm leading-relaxed text-slate-700 sm:text-base">
                                    {{ $step['summary'] }}
                                </p>
                            </div>
                            <div class="lg:col-span-5">
                                <div class="rounded-lg border border-slate-200 bg-white p-5">
                                    <h4 class="text-xs font-bold tracking-wider text-slate-500 uppercase">Keluaran Utama di Sistem</h4>
                                    <ul class="mt-3 space-y-2.5 text-sm font-medium text-slate-800">
                                        @foreach($step['outputs'] as $output)
                                            <li class="flex items-center gap-2.5">
                                                <span class="h-2 w-2 shrink-0 rounded-full bg-[#008B3D]" aria-hidden="true"></span>
                                                <span>{{ $output }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- GALERI KEGIATAN MUTU (MOVING MARQUEE KIRI KE KANAN + GRADASI HIJAU TEPI + BENTUK BERVARIASI + HOVER SCALE) --}}
        <section id="galeri" class="relative overflow-hidden bg-[#13522D] py-16 text-white lg:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-xs font-bold tracking-wider text-emerald-200 uppercase">Dokumentasi Kegiatan</p>
                        <h2 class="mt-1 text-2xl font-bold tracking-tight text-white sm:text-3xl">Galeri Penjaminan Mutu</h2>
                        <p class="mt-2 max-w-2xl text-sm text-emerald-100">
                            Rangkaian kegiatan sosialisasi standar, pendampingan eviden, Audit Mutu Internal, hingga Rapat Tinjauan Manajemen di STIKesMu Lhokseumawe.
                        </p>
                    </div>
                    {{-- <button
                        type="button"
                        @click="galleryPaused = !galleryPaused"
                        :aria-pressed="galleryPaused.toString()"
                        class="inline-flex min-h-[42px] items-center justify-center gap-2 self-start rounded-lg border border-white/30 bg-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:self-auto"
                    >
                        <span x-text="galleryPaused ? 'Putar Galeri' : 'Jeda Galeri'"></span>
                    </button> --}}
                </div>
            </div>

            <div class="relative mt-10">
                {{-- Gradasi Kiri: Hijau STIKesMu ke Transparan --}}
                <div class="pointer-events-none absolute inset-y-0 left-0 z-20 w-16 bg-gradient-to-r from-[#13522D] via-[#13522D]/80 to-transparent sm:w-32 lg:w-44" aria-hidden="true"></div>
                {{-- Gradasi Kanan: Transparan ke Hijau STIKesMu (dibalik) --}}
                <div class="pointer-events-none absolute inset-y-0 right-0 z-20 w-16 bg-gradient-to-l from-[#13522D] via-[#13522D]/80 to-transparent sm:w-32 lg:w-44" aria-hidden="true"></div>

                <div class="overflow-hidden py-4">
                    <div class="spmi-marquee-track items-center gap-6" :class="{ 'is-paused': galleryPaused }">
                        @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                            <div class="flex shrink-0 items-center gap-6 pr-6" @if($loopCopy === 1) aria-hidden="true" @endif>
                                @foreach($galleryItems as $item)
                                    <article class="group relative shrink-0 overflow-hidden rounded-2xl border border-white/20 bg-gradient-to-br {{ $item['tone'] }} {{ $item['shape'] }} shadow-md transition-transform duration-300 ease-out hover:z-10 hover:scale-[1.04]">
                                        <div class="flex h-full flex-col justify-between p-5">
                                            <span class="w-fit rounded bg-black/25 px-2.5 py-1 text-[11px] font-semibold tracking-wide text-emerald-100 uppercase">
                                                {{ $item['category'] }}
                                            </span>
                                            <div>
                                                <h3 class="text-sm font-bold leading-snug text-white sm:text-base">{{ $item['title'] }}</h3>
                                                <p class="mt-1 text-xs text-emerald-100/90">{{ $item['caption'] }}</p>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </section>

        {{-- FITUR UTAMA e-SPMI (HIERARKIS & RAPI, TIDAK COPY-PASTE) --}}
        <section id="fitur" class="border-b border-slate-200 bg-slate-50 py-16 lg:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <span class="h-7 w-1.5 rounded-full bg-[#13522D]" aria-hidden="true"></span>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Fitur Utama Aplikasi e-SPMI</h2>
                </div>
                <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">
                    Seluruh modul disusun mengikuti alur kerja nyata LPM, Auditor Internal, Pimpinan, dan Program Studi.
                </p>

                {{-- 2 Modul Inti Utama --}}
                <div class="mt-10 grid gap-6 lg:grid-cols-2">
                    <div class="rounded-xl border border-slate-300 bg-white p-7">
                        <span class="inline-block rounded bg-emerald-50 px-2.5 py-1 text-xs font-bold text-[#13522D] uppercase">Modul Inti P1 &amp; P2</span>
                        <h3 class="mt-3 text-xl font-bold text-slate-900">Manajemen Dokumen Wajib &amp; Standar SN-Dikti</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Kelola 4 dokumen wajib SPMI, master standar Pendidikan (Luaran, Proses, Masukan), Penelitian, PkM, serta standar lampauan AIK. Setiap indikator dapat ditugaskan ke seluruh unit, khusus program studi, atau unit tertentu.
                        </p>
                    </div>
                    <div class="rounded-xl border border-slate-300 bg-white p-7">
                        <span class="inline-block rounded bg-emerald-50 px-2.5 py-1 text-xs font-bold text-[#13522D] uppercase">Modul Inti Evaluasi (AMI)</span>
                        <h3 class="mt-3 text-xl font-bold text-slate-900">Evaluasi Diri &amp; Audit Mutu Internal Digital</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Penjadwalan dan plotting Tim Auditor (Ketua dan Anggota), pengisian Evaluasi Diri mandiri oleh prodi, pemeriksaan eviden (desk evaluation dan catatan visitasi), penilaian ketercapaian, hingga cetak Berita Acara AMI.
                        </p>
                    </div>
                </div>

                {{-- 4 Modul Pendukung Ringkas --}}
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <h3 class="text-base font-bold text-slate-900">Repositori Eviden Hybrid</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Mendukung unggah file PDF/Excel secara aman di server privat maupun tautan Google Drive agar hemat ruang penyimpanan.
                        </p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <h3 class="text-base font-bold text-slate-900">Temuan Audit &amp; RTL</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Pencatatan KTS Mayor, Minor, dan Observasi lengkap dengan akar masalah, PIC, batas waktu, bukti perbaikan, dan verifikasi Closed.
                        </p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <h3 class="text-base font-bold text-slate-900">Arsip RTM &amp; Duplikasi</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Dokumentasi keputusan Rapat Tinjauan Manajemen serta fitur duplikasi dan peningkatan target standar untuk siklus periode baru.
                        </p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <h3 class="text-base font-bold text-slate-900">Dashboard &amp; Export Resmi</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Grafik capaian per program studi serta unduh laporan PDF ber-kop resmi STIKesMu dan rekap Excel (.xlsx) untuk LAM-PTKes.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- UNIT KERJA & LEMBAGA (DESAIN GRID 3x2 HIJAU STIKESMU) --}}
        <section id="unit-kerja" class="relative overflow-hidden bg-gradient-to-br from-[#0A5E2C] via-[#0D6E35] to-[#084D24] py-16 text-white lg:py-24">
            <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-white/5" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-white/5" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-xs font-bold tracking-wider text-emerald-200 uppercase">
                        Unit Kerja &amp; Lembaga
                    </p>
                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-white sm:text-3xl lg:text-4xl">
                        Unit Kerja STIKes Muhammadiyah Lhokseumawe
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-emerald-50 sm:text-base">
                        Lembaga dan unit kerja pelaksana tata kelola penjaminan mutu internal yang terintegrasi dalam siklus PPEPP di lingkungan kampus.
                    </p>
                </div>

                {{-- Grid 3x2: 5 Unit Kerja & Lembaga + 1 CTA Card --}}
                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($supportUnits as $item)
                        <article class="flex flex-col justify-between rounded-2xl bg-white p-6 text-slate-900 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-md bg-emerald-50 px-2.5 py-1 text-[11px] font-bold tracking-wide text-[#008B3D] uppercase">
                                        {{ $item['badge'] }}
                                    </span>
                                    <span class="text-xs font-medium text-slate-500">{{ $item['meta'] }}</span>
                                </div>
                                <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $item['name'] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['description'] }}</p>
                            </div>
                            <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
                                <span class="font-semibold text-[#008B3D]">{{ $item['footer_label'] }}</span>
                                <span class="font-mono font-semibold text-slate-400">{{ $item['number'] }}</span>
                            </div>
                        </article>
                    @endforeach

                    {{-- Card ke-6: CTA Portal e-SPMI --}}
                    <div class="flex flex-col justify-between rounded-2xl border border-white/25 bg-white/10 p-6 text-white">
                        <div>
                            <p class="text-xs font-bold tracking-wider text-yellow-300 uppercase">Portal Mutu Internal</p>
                            <h3 class="mt-2 text-xl font-bold text-white">Akses Aplikasi e-SPMI</h3>
                            <p class="mt-2 text-sm leading-relaxed text-emerald-50">
                                Masuk sesuai peran Anda (LPM, Pimpinan, Auditor Internal, atau Unit Kerja) untuk mengelola capaian standar, eviden, dan Audit Mutu Internal.
                            </p>
                        </div>
                        <a
                            href="{{ route('login') }}"
                            class="mt-6 inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-[#13522D] transition hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        >
                            Masuk Portal e-SPMI
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- FOOTER DARK NAVY KHAS WEB RESMI STIKESMU (3 KOLOM + PETA + BACK TO TOP) --}}
    <footer class="bg-[#0B1628] text-slate-300">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-12">
                {{-- Kolom 1: Identitas & Peta --}}
                <div class="md:col-span-5">
                    <div class="flex items-center gap-3">
                        <img
                            src="{{ asset('LOGO.png') }}"
                            alt="Logo STIKes Muhammadiyah Lhokseumawe"
                            width="44"
                            height="44"
                            class="h-11 w-11 shrink-0 rounded-full object-contain"
                        >
                        <div>
                            <p class="text-base font-bold text-white">STIKes Muhammadiyah</p>
                            <p class="text-xs tracking-wider text-slate-400 uppercase">Lhokseumawe</p>
                        </div>
                    </div>

                    <div class="mt-5 overflow-hidden rounded-xl border border-slate-700 bg-slate-900">
                        <iframe
                            title="Peta Lokasi STIKes Muhammadiyah Lhokseumawe"
                            src="https://www.google.com/maps?q=STIKes+Muhammadiyah+Lhokseumawe&output=embed"
                            width="400"
                            height="150"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            class="h-[150px] w-full border-0"
                        ></iframe>
                    </div>

                    <p class="mt-4 text-xs leading-relaxed text-slate-400">
                        Jl. Banda Aceh - Medan No. Km. 257, Blang Mangat, Kec. Muara Satu, Kota Lhokseumawe, Aceh 24353
                    </p>
                </div>

                {{-- Kolom 2: Tautan Cepat --}}
                <div class="md:col-span-3">
                    <h2 class="text-xs font-bold tracking-wider text-white uppercase">Tautan Cepat</h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="#beranda" class="transition hover:text-emerald-400">&rsaquo; Beranda Utama</a></li>
                        <li><a href="#tentang" class="transition hover:text-emerald-400">&rsaquo; Tentang e-SPMI</a></li>
                        <li><a href="#ppepp" class="transition hover:text-emerald-400">&rsaquo; Siklus PPEPP</a></li>
                        <li><a href="#galeri" class="transition hover:text-emerald-400">&rsaquo; Galeri Mutu</a></li>
                        <li><a href="#fitur" class="transition hover:text-emerald-400">&rsaquo; Fitur Sistem</a></li>
                        <li><a href="#unit-kerja" class="transition hover:text-emerald-400">&rsaquo; Program Studi &amp; Unit</a></li>
                    </ul>
                </div>

                {{-- Kolom 3: Portal & Layanan --}}
                <div class="md:col-span-4">
                    <h2 class="text-xs font-bold tracking-wider text-white uppercase">Portal &amp; Dokumen Mutu</h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li>
                            <a href="{{ route('login') }}" class="transition hover:text-emerald-400">Masuk Aplikasi e-SPMI</a>
                        </li>
                        <li>
                            <button type="button" @click="policyModalOpen = true" class="text-left transition hover:text-emerald-400">
                                Dokumen Kebijakan SPMI
                            </button>
                        </li>
                        <li>
                            <button type="button" @click="guideModalOpen = true" class="text-left transition hover:text-emerald-400">
                                Panduan Penggunaan Aplikasi
                            </button>
                        </li>
                        <li>
                            <a href="https://stikeslhokseumawe.ac.id/" target="_blank" rel="noopener noreferrer" class="transition hover:text-emerald-400">
                                Website Resmi STIKesMu Lhokseumawe
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-slate-800 pt-6 text-xs text-slate-400 sm:flex-row">
                <p>&copy; {{ date('Y') }} STIKes Muhammadiyah Lhokseumawe. Seluruh hak cipta dilindungi.</p>
                <a
                    href="#beranda"
                    aria-label="Kembali ke atas halaman"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-[#008B3D] text-white shadow transition hover:bg-[#007031] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </footer>

    {{-- MODAL 1: KEBIJAKAN SPMI (RAPI DI TENGAH, CARD TERPISAH, ARROW KIRI, TEKS KANAN, HOVER GREEN PROGRESS BAR DI BAWAH) --}}
    <div
        x-show="policyModalOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="policy-modal-title"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/55 p-4 backdrop-blur-sm"
        @click.self="policyModalOpen = false"
    >
        <div
            x-show="policyModalOpen"
            x-transition
            class="max-h-[85vh] w-full max-w-2xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xl flex flex-col"
        >
            <div class="flex items-center justify-between border-b border-slate-200 bg-[#13522D] px-6 py-4 text-white">
                <div>
                    <h2 id="policy-modal-title" class="text-lg font-bold text-white">Dokumen &amp; Kebijakan SPMI</h2>
                    <p class="text-xs text-emerald-100">4 perangkat dokumen wajib penjaminan mutu STIKesMu Lhokseumawe</p>
                </div>
                <button
                    type="button"
                    @click="policyModalOpen = false"
                    aria-label="Tutup modal kebijakan SPMI"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-white/80 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-3 overflow-y-auto p-6">
                @foreach($policies as $doc)
                    <a
                        href="{{ $doc['url'] }}"
                        @if($doc['is_external']) target="_blank" rel="noopener noreferrer" @endif
                        class="group relative block overflow-hidden rounded-xl border border-slate-200 bg-white p-4 transition hover:border-emerald-300 hover:bg-emerald-50/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#008B3D]"
                    >
                        <div class="flex items-start gap-4">
                            {{-- Kiri: Arrow Icon ke Kanan --}}
                            <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-[#008B3D] transition group-hover:bg-[#008B3D] group-hover:text-white">
                                <svg class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </div>
                            {{-- Kanan: Tulisan Dokumen --}}
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-semibold text-slate-700">{{ $doc['code'] }}</span>
                                    <span class="text-xs font-semibold text-[#008B3D]">{{ $doc['category'] }} ({{ $doc['year'] }})</span>
                                </div>
                                <h3 class="mt-1 text-sm font-bold text-slate-900 sm:text-base">{{ $doc['title'] }}</h3>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $doc['description'] }}</p>
                            </div>
                        </div>
                        {{-- Progress Hijau Berjalan Kiri ke Kanan di Bawah Card saat Hover --}}
                        <span class="pointer-events-none absolute inset-x-0 bottom-0 h-1 origin-left scale-x-0 bg-[#008B3D] transition-transform duration-300 ease-out group-hover:scale-x-100" aria-hidden="true"></span>
                    </a>
                @endforeach
            </div>

            <div class="flex items-center justify-between border-t border-slate-200 bg-slate-50 px-6 py-3.5">
                <span class="text-xs text-slate-600">Masuk ke portal untuk mengunduh versi lengkap arsip SPMI.</span>
                <button
                    type="button"
                    @click="policyModalOpen = false"
                    class="min-h-[40px] rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL 2: PANDUAN APLIKASI PER PERAN --}}
    <div
        x-show="guideModalOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="guide-modal-title"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/55 p-4 backdrop-blur-sm"
        @click.self="guideModalOpen = false"
    >
        <div
            x-show="guideModalOpen"
            x-transition
            class="max-h-[85vh] w-full max-w-2xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xl flex flex-col"
        >
            <div class="flex items-center justify-between border-b border-slate-200 bg-[#13522D] px-6 py-4 text-white">
                <div>
                    <h2 id="guide-modal-title" class="text-lg font-bold text-white">Panduan Penggunaan e-SPMI</h2>
                    <p class="text-xs text-emerald-100">Alur singkat penggunaan aplikasi berdasarkan peran pengguna</p>
                </div>
                <button
                    type="button"
                    @click="guideModalOpen = false"
                    aria-label="Tutup modal panduan aplikasi"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-white/80 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-3 overflow-y-auto p-6">
                @php
                    $guides = [
                        ['role' => 'Admin / LPM', 'desc' => 'Unggah 4 dokumen wajib SPMI, susun Master Standar SN-Dikti, buka periode akademik, plotting Tim Auditor, arsipkan RTM, dan duplikasi standar periode baru.'],
                        ['role' => 'Auditee (Prodi / Unit)', 'desc' => 'Isi realisasi capaian standar, unggah eviden (PDF/Excel atau tautan Google Drive), isi Evaluasi Diri mandiri, dan laporkan RTL beserta bukti perbaikan temuan.'],
                        ['role' => 'Auditor Internal', 'desc' => 'Lakukan desk evaluation eviden prodi, catat hasil visitasi, tetapkan skor dan status ketercapaian, buat temuan audit, verifikasi Closed, dan cetak Berita Acara AMI.'],
                        ['role' => 'Pimpinan Kampus', 'desc' => 'Pantau dashboard ketercapaian standar seluruh prodi secara real-time, tinjau status temuan terbuka, dan unduh laporan eksekutif PDF maupun Excel.'],
                    ];
                @endphp

                @foreach($guides as $guide)
                    <a
                        href="{{ route('login') }}"
                        class="group relative block overflow-hidden rounded-xl border border-slate-200 bg-white p-4 transition hover:border-emerald-300 hover:bg-emerald-50/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#008B3D]"
                    >
                        <div class="flex items-start gap-4">
                            <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-[#008B3D] transition group-hover:bg-[#008B3D] group-hover:text-white">
                                <svg class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="text-sm font-bold text-slate-900 sm:text-base">Panduan {{ $guide['role'] }}</h3>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $guide['desc'] }}</p>
                            </div>
                        </div>
                        <span class="pointer-events-none absolute inset-x-0 bottom-0 h-1 origin-left scale-x-0 bg-[#008B3D] transition-transform duration-300 ease-out group-hover:scale-x-100" aria-hidden="true"></span>
                    </a>
                @endforeach
            </div>

            <div class="flex items-center justify-between border-t border-slate-200 bg-slate-50 px-6 py-3.5">
                <a href="{{ route('login') }}" class="text-xs font-semibold text-[#008B3D] hover:underline">Lanjut ke Halaman Login</a>
                <button
                    type="button"
                    @click="guideModalOpen = false"
                    class="min-h-[40px] rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>
</body>
</html>
