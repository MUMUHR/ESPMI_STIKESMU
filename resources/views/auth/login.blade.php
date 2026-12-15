<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | e-SPMI STIKes Muhammadiyah Lhokseumawe</title>
    <link rel="icon" type="image/png" href="{{ asset('LOGO.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">
        {{-- Kiri: Panel Branding Hijau STIKesMu (standar Halamn_Login.png) --}}
        <div class="relative isolate hidden flex-col justify-between overflow-hidden bg-[#13522D] p-10 text-white lg:flex">
            <img
                src="{{ asset('bg_stikes.png') }}"
                alt=""
                width="1920"
                height="1080"
                fetchpriority="high"
                class="pointer-events-none absolute inset-0 -z-20 h-full w-full object-cover object-center"
            >
            <div class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-br from-[#0F5A2F]/90 via-[#157A3F]/85 to-[#0D3B20]/92" aria-hidden="true"></div>
            <a href="{{ route('landing') }}" class="flex items-center gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                <img
                    src="{{ asset('LOGO.png') }}"
                    alt="Logo STIKes Muhammadiyah Lhokseumawe"
                    width="40"
                    height="40"
                    class="h-10 w-10 shrink-0 rounded-full object-contain"
                >
                <span class="text-base font-bold tracking-wide">STIKes Muhammadiyah</span>
            </a>

            <div class="max-w-lg">
                <h1 class="text-4xl font-bold leading-tight text-white">
                    Selamat Datang di Portal STIKes Muhammadiyah
                </h1>
                <p class="mt-4 text-base leading-relaxed text-emerald-50">
                    STIKes Muhammadiyah Lhokseumawe. Platform resmi Sistem Penjaminan Mutu Internal berbasis standar SN-Dikti (Permendikbudristek No. 53 Tahun 2023) dan siklus PPEPP dalam satu akses.
                </p>
            </div>

            <p class="text-xs text-emerald-100/80">
                &copy; {{ date('Y') }} STIKesMu Lhokseumawe. All rights reserved.
            </p>
        </div>

        {{-- Kanan: Form Masuk --}}
        <main class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-16">
            <div class="mx-auto w-full max-w-md">
                <a href="{{ route('landing') }}" class="inline-flex p-3  items-center text-xs bg-[#008B3D] rounded-lg font-semibold  text-white ">
                    &lsaquo; Kembali ke Beranda e-SPMI
                </a>

                <h2 class="mt-6 text-2xl font-bold tracking-tight text-slate-900">Masuk ke Akun</h2>
                <p class="mt-1 text-sm text-slate-600">Masukkan email atau NIDN/NIP dan password untuk melanjutkan.</p>

                @if(session('success'))
                    <div class="mt-5 rounded-lg border border-emerald-200 bg-emerald-50 p-3.5 text-sm text-emerald-800" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mt-5 rounded-lg border border-red-200 bg-red-50 p-3.5 text-sm text-red-800" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="mt-7 space-y-5">
                    @csrf
                    <div>
                        <label for="login" class="block text-sm font-medium text-slate-700">Email atau NIDN/NIP</label>
                        <input
                            id="login"
                            name="login"
                            type="text"
                            value="{{ old('login') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Contoh: lpm@stikesmu.ac.id"
                            class="mt-1.5 p-3 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-[#008B3D] focus:ring-[#008B3D]"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="mt-1.5 p-3 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-[#008B3D] focus:ring-[#008B3D]"
                        >
                    </div>

                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-[#008B3D] focus:ring-[#008B3D]">
                        <label for="remember" class="ml-2 block text-sm text-slate-700">Ingat saya</label>
                    </div>

                    <button
                        type="submit"
                        class="flex min-h-[46px] w-full items-center justify-center rounded-lg bg-[#008B3D] px-4 py-2.5 text-sm font-bold tracking-wide text-white uppercase shadow-sm transition hover:bg-[#007031] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#008B3D] focus-visible:ring-offset-2"
                    >
                        MASUK
                    </button>
                </form>

                <p class="mt-6 text-center text-xs text-slate-500">
                    Belum punya akun? Silakan hubungi Admin LPM STIKesMu untuk mendapatkan akses.
                </p>
            </div>
        </main>
    </div>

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
            @if($errors->any())
                window.Swal.fire({
                    icon: 'error',
                    title: 'Gagal Masuk',
                    text: @json($errors->first()),
                    confirmButtonColor: '#13522D',
                });
            @endif
        });
    </script>
</body>
</html>
