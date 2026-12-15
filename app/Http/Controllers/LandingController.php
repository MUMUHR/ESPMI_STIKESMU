<?php

namespace App\Http\Controllers;

use App\Models\SpmiDocument;
use App\Models\Unit;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class LandingController extends Controller
{
    public function index(): View
    {
        $policies = $this->getPolicyDocuments();
        $units = $this->getUnits();

        $ppeppSteps = [
            [
                'code' => 'P1',
                'title' => 'Penetapan',
                'actor' => 'Admin / LPM',
                'summary' => 'LPM menyusun dan menetapkan 4 perangkat dokumen SPMI (Kebijakan, Manual PPEPP, Standar, Formulir) serta indikator dan target mutu SN-Dikti 53/2023 dan standar lampauan kampus.',
                'outputs' => ['4 Dokumen Wajib SPMI', 'Master Standar SN-Dikti & AIK', 'Target Indikator per Periode'],
            ],
            [
                'code' => 'P2',
                'title' => 'Pelaksanaan',
                'actor' => 'Program Studi & Unit Kerja (Auditee)',
                'summary' => 'Setiap program studi dan unit kerja melaksanakan standar yang ditetapkan, mencatat realisasi capaian, serta mengunggah bukti pelaksanaan (eviden) berupa file PDF/Excel atau tautan Google Drive.',
                'outputs' => ['Realisasi Capaian Standar', 'Repositori Eviden Hybrid', 'Pantauan Kelengkapan Real-Time'],
            ],
            [
                'code' => 'E',
                'title' => 'Evaluasi',
                'actor' => 'Auditee, LPM & Auditor Internal',
                'summary' => 'Unit mengisi Evaluasi Diri mandiri, kemudian Tim Auditor Internal melakukan desk evaluation, visitasi lapangan, penilaian ketercapaian (Melampaui, Tercapai, Belum Tercapai), dan menerbitkan Berita Acara AMI.',
                'outputs' => ['Evaluasi Diri Mandiri', 'Penilaian Desk Evaluation & Visitasi', 'Berita Acara AMI Siap Cetak'],
            ],
            [
                'code' => 'P3',
                'title' => 'Pengendalian',
                'actor' => 'Auditor Internal, Auditee & LPM',
                'summary' => 'Ketidaksesuaian hasil audit dicatat sebagai Temuan (Mayor, Minor, Observasi). Auditee menyusun Rencana Tindak Lanjut (RTL) beserta akar masalah, PIC, tenggat waktu, dan bukti perbaikan hingga diverifikasi Closed.',
                'outputs' => ['Daftar Temuan (KTS / Observasi)', 'Rencana Tindak Lanjut (RTL)', 'Verifikasi Status Closed'],
            ],
            [
                'code' => 'P4',
                'title' => 'Peningkatan',
                'actor' => 'Pimpinan & LPM',
                'summary' => 'Pimpinan melaksanakan Rapat Tinjauan Manajemen (RTM) untuk meninjau capaian mutu secara menyeluruh. LPM mengarsipkan keputusan RTM dan menduplikasi standar untuk menaikkan target pada periode berikutnya.',
                'outputs' => ['Arsip Keputusan RTM', 'Laporan Eksekutif PDF & Excel', 'Duplikasi & Peningkatan Target Standar'],
            ],
        ];

        $galleryItems = [
            [
                'title' => 'Sosialisasi Siklus PPEPP & SN-Dikti 53/2023',
                'category' => 'Penetapan Mutu',
                'shape' => 'w-80 h-52',
                'tone' => 'from-[#13522D] via-[#1B6E3D] to-[#0D3B20]',
                'caption' => 'Placeholder Foto Kegiatan 01 (ganti di public/images/gallery/)',
            ],
            [
                'title' => 'Pendampingan Pengisian Eviden Prodi',
                'category' => 'Pelaksanaan',
                'shape' => 'w-56 h-56',
                'tone' => 'from-[#166534] via-[#15803D] to-[#14532D]',
                'caption' => 'Placeholder Foto Kegiatan 02',
            ],
            [
                'title' => 'Desk Evaluation & Visitasi AMI Internal',
                'category' => 'Evaluasi AMI',
                'shape' => 'w-64 h-44',
                'tone' => 'from-[#0F5132] via-[#198754] to-[#0D3B20]',
                'caption' => 'Placeholder Foto Kegiatan 03',
            ],
            [
                'title' => 'Rapat Tinjauan Manajemen (RTM) Pimpinan',
                'category' => 'Peningkatan',
                'shape' => 'w-48 h-60',
                'tone' => 'from-[#14532D] via-[#0F766E] to-[#134E4A]',
                'caption' => 'Placeholder Foto Kegiatan 04',
            ],
            [
                'title' => 'Koordinasi Kesiapan Akreditasi LAM-PTKes',
                'category' => 'Akreditasi',
                'shape' => 'w-72 h-52',
                'tone' => 'from-[#1B6E3D] via-[#15803D] to-[#13522D]',
                'caption' => 'Placeholder Foto Kegiatan 05',
            ],
            [
                'title' => 'Pelatihan Auditor Mutu Internal STIKesMu',
                'category' => 'Auditor Internal',
                'shape' => 'w-56 h-56',
                'tone' => 'from-[#0D3B20] via-[#166534] to-[#008B3D]',
                'caption' => 'Placeholder Foto Kegiatan 06',
            ],
        ];

        $supportUnits = [
            [
                'badge' => 'LEMBAGA MUTU',
                'meta' => 'Kode: LPM',
                'name' => 'Lembaga Penjaminan Mutu (LPM)',
                'description' => 'Koordinator penetapan standar SN-Dikti, penjadwalan Audit Mutu Internal (AMI), verifikasi tindak lanjut, dan pelaporan RTM.',
                'footer_label' => 'Pengelola Utama Siklus PPEPP',
                'number' => '01',
            ],
            [
                'badge' => 'LEMBAGA RISET & PKM',
                'meta' => 'Kode: LPPM',
                'name' => 'Lembaga Penelitian & PkM',
                'description' => 'Mengelola pemenuhan standar penelitian dosen, publikasi ilmiah terakreditasi, serta pengabdian kepada masyarakat berbasis kesehatan.',
                'footer_label' => 'Standar Penelitian & PkM',
                'number' => '02',
            ],
            [
                'badge' => 'UNIT LAYANAN AKADEMIK',
                'meta' => 'Kode: BAAK',
                'name' => 'Biro Administrasi Akademik',
                'description' => 'Mendukung layanan administrasi perkuliahan, registrasi mahasiswa, kurikulum, yudisium, dan pelaporan data akademik.',
                'footer_label' => 'Standar Layanan Akademik',
                'number' => '03',
            ],
            [
                'badge' => 'UNIT TATA KELOLA',
                'meta' => 'Kode: BAUK',
                'name' => 'Biro Administrasi Umum & Keuangan',
                'description' => 'Mengelola pemenuhan standar pembiayaan, tata kelola SDM tenaga kependidikan, serta pemeliharaan sarana prasarana kampus.',
                'footer_label' => 'Standar Non-Akademik & Keuangan',
                'number' => '04',
            ],
            [
                'badge' => 'UNIT PENUNJANG',
                'meta' => 'Kode: PERPUS',
                'name' => 'Perpustakaan & Laboratorium',
                'description' => 'Menyediakan sumber belajar referensi kesehatan, koleksi digital, dan fasilitas praktikum laboratorium klinis berstandar mutu.',
                'footer_label' => 'Standar Sarana Pembelajaran',
                'number' => '05',
            ],
        ];

        return view('landing', compact('policies', 'supportUnits', 'ppeppSteps', 'galleryItems'));
    }

    private function getPolicyDocuments(): array
    {
        try {
            if (Schema::hasTable('spmi_documents')) {
                $records = SpmiDocument::where('status', 'berlaku')
                    ->orderByRaw("FIELD(category, 'kebijakan', 'manual', 'standar', 'formulir')")
                    ->limit(8)
                    ->get();

                if ($records->isNotEmpty()) {
                    return $records->map(fn (SpmiDocument $doc) => [
                        'code' => $doc->code,
                        'title' => $doc->title,
                        'category' => ucfirst($doc->category),
                        'year' => (string) $doc->effective_year,
                        'description' => $doc->description ?: 'Dokumen resmi perangkat SPMI STIKes Muhammadiyah Lhokseumawe.',
                        'url' => $doc->storage_type === 'link' && $doc->external_url ? $doc->external_url : route('login'),
                        'is_external' => $doc->storage_type === 'link' && (bool) $doc->external_url,
                    ])->all();
                }
            }
        } catch (Throwable) {
            // Fall back to default reference documents when database is not yet migrated.
        }

        return [
            [
                'code' => 'SPMI-KEB-01',
                'title' => 'Kebijakan Sistem Penjaminan Mutu Internal (SPMI)',
                'category' => 'Kebijakan',
                'year' => '2026',
                'description' => 'Deklarasi komitmen mutu, prinsip PPEPP, dan tata kelola penjaminan mutu STIKes Muhammadiyah Lhokseumawe mengacu Permendikbudristek No. 53 Tahun 2023.',
                'url' => route('login'),
                'is_external' => false,
            ],
            [
                'code' => 'SPMI-MAN-01',
                'title' => 'Manual / Pedoman Pelaksanaan Siklus PPEPP',
                'category' => 'Manual',
                'year' => '2026',
                'description' => 'Panduan langkah operasional Penetapan, Pelaksanaan, Evaluasi (AMI), Pengendalian (RTL), dan Peningkatan standar untuk seluruh unit kerja.',
                'url' => route('login'),
                'is_external' => false,
            ],
            [
                'code' => 'SPMI-STD-01',
                'title' => 'Buku Standar Mutu SN-Dikti & Standar Lampauan',
                'category' => 'Standar',
                'year' => '2026',
                'description' => 'Butir pernyataan standar Pendidikan (Luaran, Proses, Masukan), Penelitian, PkM, serta standar tambahan Al-Islam dan Kemuhammadiyahan (AIK).',
                'url' => route('login'),
                'is_external' => false,
            ],
            [
                'code' => 'SPMI-FRM-01',
                'title' => 'Formulir Mutu & Instrumen Audit Mutu Internal (AMI)',
                'category' => 'Formulir',
                'year' => '2026',
                'description' => 'Template lembar Evaluasi Diri, Daftar Tilik Audit, Berita Acara AMI, Formulir PTK/RTL, dan Notulensi Rapat Tinjauan Manajemen.',
                'url' => route('login'),
                'is_external' => false,
            ],
        ];
    }

    private function getUnits(): array
    {
        try {
            if (Schema::hasTable('units')) {
                $records = Unit::where('is_active', true)->orderBy('type')->orderBy('name')->get();
                if ($records->isNotEmpty()) {
                    return $records->map(fn (Unit $unit) => [
                        'code' => $unit->code,
                        'name' => $unit->name,
                        'type' => $unit->type,
                        'level' => $unit->level,
                        'head_name' => $unit->head_name,
                    ])->all();
                }
            }
        } catch (Throwable) {
            // Fall back to default STIKesMu units list when database is not yet migrated.
        }

        return [
            ['code' => 'KEP-S1', 'name' => 'S1 Ilmu Keperawatan', 'type' => 'prodi', 'level' => 'S1', 'head_name' => 'Kaprodi S1 Ilmu Keperawatan'],
            ['code' => 'NERS', 'name' => 'Profesi Ners', 'type' => 'prodi', 'level' => 'Profesi', 'head_name' => 'Kaprodi Profesi Ners'],
            ['code' => 'GIZI-S1', 'name' => 'S1 Gizi', 'type' => 'prodi', 'level' => 'S1', 'head_name' => 'Kaprodi S1 Gizi'],
            ['code' => 'KEP-D3', 'name' => 'D-III Keperawatan', 'type' => 'prodi', 'level' => 'D-III', 'head_name' => 'Kaprodi D-III Keperawatan'],
            ['code' => 'FARM-D3', 'name' => 'D-III Farmasi', 'type' => 'prodi', 'level' => 'D-III', 'head_name' => 'Kaprodi D-III Farmasi'],
            ['code' => 'LPM', 'name' => 'Lembaga Penjaminan Mutu (LPM)', 'type' => 'lembaga', 'level' => null, 'head_name' => 'Ketua LPM'],
            ['code' => 'LPPM', 'name' => 'Lembaga Penelitian dan Pengabdian kepada Masyarakat', 'type' => 'lembaga', 'level' => null, 'head_name' => 'Ketua LPPM'],
            ['code' => 'BAAK', 'name' => 'Biro Administrasi Akademik dan Kemahasiswaan', 'type' => 'unit', 'level' => null, 'head_name' => 'Kepala BAAK'],
            ['code' => 'BAUK', 'name' => 'Biro Administrasi Umum dan Keuangan', 'type' => 'unit', 'level' => null, 'head_name' => 'Kepala BAUK'],
            ['code' => 'PERPUS', 'name' => 'Unit Perpustakaan dan Laboratorium', 'type' => 'unit', 'level' => null, 'head_name' => 'Kepala Perpustakaan'],
        ];
    }
}
