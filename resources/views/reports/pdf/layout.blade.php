<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Laporan e-SPMI')</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        .kop { border-bottom: 3px solid #13522D; padding-bottom: 8px; margin-bottom: 14px; text-align: center; }
        .kop h1 { margin: 0; font-size: 14px; color: #13522D; text-transform: uppercase; }
        .kop h2 { margin: 2px 0; font-size: 11px; color: #0f172a; }
        .kop p { margin: 2px 0 0; font-size: 8.5px; color: #475569; }
        .doc-title { text-align: center; font-size: 12px; font-weight: bold; margin: 10px 0 12px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { background: #13522D; color: #ffffff; padding: 6px; border: 1px solid #0f3d22; text-align: left; font-size: 9px; }
        td { padding: 5px 6px; border: 1px solid #cbd5e1; vertical-align: top; font-size: 9px; }
        .meta { margin-bottom: 10px; font-size: 9.5px; }
        .sign-grid { width: 100%; margin-top: 28px; border: none; }
        .sign-grid td { border: none; width: 50%; text-align: center; padding-top: 10px; }
        .sign-space { height: 55px; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>STIKes Muhammadiyah Lhokseumawe</h1>
        <h2>Lembaga Penjaminan Mutu (LPM) | Sistem Penjaminan Mutu Internal (e-SPMI)</h2>
        <p>Jl. Banda Aceh - Medan No. Km. 257, Blang Mangat, Kec. Muara Satu, Kota Lhokseumawe, Aceh 24353</p>
    </div>

    @yield('content')
</body>
</html>
