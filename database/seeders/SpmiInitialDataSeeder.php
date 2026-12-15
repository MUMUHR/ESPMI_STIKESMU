<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\Indicator;
use App\Models\SpmiDocument;
use App\Models\Standard;
use App\Models\StandardCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class SpmiInitialDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'lpm@stikesmu.ac.id')->firstOrFail();

        $period = AcademicPeriod::updateOrCreate(
            ['code' => '2026/2027'],
            [
                'name' => 'Siklus SPMI Tahun Akademik 2026/2027',
                'start_date' => '2026-09-01',
                'end_date' => '2027-08-31',
                'cycle_stage' => AcademicPeriod::STAGE_PELAKSANAAN,
                'is_active' => true,
            ]
        );

        $documents = [
            [
                'code' => 'SPMI-KEB-01',
                'title' => 'Dokumen Kebijakan SPMI STIKes Muhammadiyah Lhokseumawe',
                'category' => 'kebijakan',
                'version' => '2.0',
                'effective_year' => 2026,
                'status' => 'berlaku',
                'storage_type' => 'link',
                'external_url' => 'https://drive.google.com',
                'description' => 'Kebijakan dasar penyelenggaraan SPMI mengacu Permendikbudristek No. 53 Tahun 2023.',
                'uploaded_by' => $admin->id,
            ],
            [
                'code' => 'SPMI-MAN-01',
                'title' => 'Manual Pelaksanaan Siklus PPEPP STIKesMu Lhokseumawe',
                'category' => 'manual',
                'version' => '2.0',
                'effective_year' => 2026,
                'status' => 'berlaku',
                'storage_type' => 'link',
                'external_url' => 'https://drive.google.com',
                'description' => 'Pedoman tertulis tahapan Penetapan, Pelaksanaan, Evaluasi, Pengendalian, dan Peningkatan standar.',
                'uploaded_by' => $admin->id,
            ],
            [
                'code' => 'SPMI-STD-01',
                'title' => 'Buku Standar Mutu SN-Dikti dan Standar Lampauan STIKesMu',
                'category' => 'standar',
                'version' => '2.0',
                'effective_year' => 2026,
                'status' => 'berlaku',
                'storage_type' => 'link',
                'external_url' => 'https://drive.google.com',
                'description' => 'Kumpulan butir standar Pendidikan, Penelitian, PkM, serta standar tambahan Al-Islam dan Kemuhammadiyahan.',
                'uploaded_by' => $admin->id,
            ],
            [
                'code' => 'SPMI-FRM-01',
                'title' => 'Bundel Formulir Mutu dan Instrumen Audit Mutu Internal (AMI)',
                'category' => 'formulir',
                'version' => '2.0',
                'effective_year' => 2026,
                'status' => 'berlaku',
                'storage_type' => 'link',
                'external_url' => 'https://drive.google.com',
                'description' => 'Formulir evaluasi diri, daftar tilik, berita acara AMI, PTK/RTL, dan notulensi RTM.',
                'uploaded_by' => $admin->id,
            ],
        ];

        foreach ($documents as $doc) {
            SpmiDocument::updateOrCreate(['code' => $doc['code']], $doc);
        }

        $categories = StandardCategory::all()->keyBy('code');

        $standardsData = [
            [
                'category_code' => 'SNP-LUARAN',
                'code' => 'STD-LUARAN-01',
                'name' => 'Standar Kompetensi Lulusan',
                'description' => 'Kriteria minimal kesatuan sikap, keterampilan, dan pengetahuan lulusan tenaga kesehatan.',
                'indicators' => [
                    [
                        'code' => 'STD-LUARAN-01.1',
                        'statement' => 'Program studi memastikan capaian pembelajaran lulusan sesuai profil lulusan dan KKNI.',
                        'indicator_text' => 'Persentase kelulusan tepat waktu dan tingkat kelulusan Uji Kompetensi Nasional (UKOM).',
                        'target_value' => '>= 85%',
                        'unit_measure' => '%',
                        'measurement_type' => 'kuantitatif',
                        'unit_scope' => 'prodi_only',
                    ],
                    [
                        'code' => 'STD-LUARAN-01.2',
                        'statement' => 'Lulusan memiliki indeks prestasi kumulatif yang memenuhi standar mutu institusi.',
                        'indicator_text' => 'Rata-rata IPK lulusan pada periode yudisium berjalan.',
                        'target_value' => '>= 3.25',
                        'unit_measure' => 'IPK',
                        'measurement_type' => 'kuantitatif',
                        'unit_scope' => 'prodi_only',
                    ],
                ],
            ],
            [
                'category_code' => 'SNP-PROSES',
                'code' => 'STD-PROSES-01',
                'name' => 'Standar Proses Pembelajaran dan Penilaian',
                'description' => 'Perencanaan, pelaksanaan, dan evaluasi proses pembelajaran serta praktik klinik/laboratorium.',
                'indicators' => [
                    [
                        'code' => 'STD-PROSES-01.1',
                        'statement' => 'Setiap mata kuliah memiliki Rencana Pembelajaran Semester (RPS) yang mutakhir dan tervalidasi.',
                        'indicator_text' => 'Persentase mata kuliah yang memiliki dokumen RPS disahkan sebelum perkuliahan dimulai.',
                        'target_value' => '100%',
                        'unit_measure' => '%',
                        'measurement_type' => 'kuantitatif',
                        'unit_scope' => 'prodi_only',
                    ],
                    [
                        'code' => 'STD-PROSES-01.2',
                        'statement' => 'Pelaksanaan perkuliahan memenuhi jumlah pertemuan minimal sesuai kalender akademik.',
                        'indicator_text' => 'Persentase keterlaksanaan minimal 14 kali pertemuan tatap muka/praktik per semester.',
                        'target_value' => '>= 95%',
                        'unit_measure' => '%',
                        'measurement_type' => 'kuantitatif',
                        'unit_scope' => 'prodi_only',
                    ],
                ],
            ],
            [
                'category_code' => 'SNP-MASUKAN',
                'code' => 'STD-MASUKAN-01',
                'name' => 'Standar Dosen, Tenaga Kependidikan, dan Sarana Prasarana',
                'description' => 'Kualifikasi sumber daya manusia dan kesiapan fasilitas pembelajaran/laboratorium kesehatan.',
                'indicators' => [
                    [
                        'code' => 'STD-MASUKAN-01.1',
                        'statement' => 'Kualifikasi akademik dosen tetap minimal berpendidikan Magister (S2) relevan dengan bidang prodi.',
                        'indicator_text' => 'Persentase dosen tetap berkualifikasi minimal S2/Spesialis dengan NIDN aktif.',
                        'target_value' => '100%',
                        'unit_measure' => '%',
                        'measurement_type' => 'kuantitatif',
                        'unit_scope' => 'prodi_only',
                    ],
                ],
            ],
            [
                'category_code' => 'PENELITIAN',
                'code' => 'STD-PEN-01',
                'name' => 'Standar Hasil dan Proses Penelitian',
                'description' => 'Kesesuaian penelitian dosen dengan peta jalan penelitian dan luaran publikasi ilmiah.',
                'indicators' => [
                    [
                        'code' => 'STD-PEN-01.1',
                        'statement' => 'Setiap dosen tetap melaksanakan penelitian dan mempublikasikan hasilnya pada jurnal terakreditasi.',
                        'indicator_text' => 'Jumlah publikasi ilmiah dosen per tahun akademik pada jurnal nasional terakreditasi SINTA atau internasional.',
                        'target_value' => '>= 1 Artikel / Dosen',
                        'unit_measure' => 'Artikel',
                        'measurement_type' => 'kuantitatif',
                        'unit_scope' => 'prodi_only',
                    ],
                ],
            ],
            [
                'category_code' => 'PKM',
                'code' => 'STD-PKM-01',
                'name' => 'Standar Pengabdian kepada Masyarakat',
                'description' => 'Pelaksanaan kegiatan pengabdian berbasis keilmuan kesehatan yang melibatkan mahasiswa.',
                'indicators' => [
                    [
                        'code' => 'STD-PKM-01.1',
                        'statement' => 'Program studi menyelenggarakan kegiatan pengabdian masyarakat yang melibatkan dosen dan mahasiswa.',
                        'indicator_text' => 'Persentase dosen tetap yang melaksanakan minimal 1 kegiatan PkM terdokumentasi per tahun.',
                        'target_value' => '>= 80%',
                        'unit_measure' => '%',
                        'measurement_type' => 'kuantitatif',
                        'unit_scope' => 'prodi_only',
                    ],
                ],
            ],
            [
                'category_code' => 'LAMPAUAN',
                'code' => 'STD-AIK-01',
                'name' => 'Standar Al-Islam dan Kemuhammadiyahan (AIK) serta Tata Kelola',
                'description' => 'Standar lampauan ciri khas STIKes Muhammadiyah Lhokseumawe dan kepatuhan layanan unit kerja.',
                'indicators' => [
                    [
                        'code' => 'STD-AIK-01.1',
                        'statement' => 'Seluruh unit kerja dan program studi mengintegrasikan nilai Al-Islam dan Kemuhammadiyahan dalam kegiatan akademik dan layanan.',
                        'indicator_text' => 'Ketersediaan laporan kegiatan pembinaan AIK bagi sivitas akademika pada tahun berjalan.',
                        'target_value' => 'Minimal 2 Kegiatan / Tahun',
                        'unit_measure' => 'Kegiatan',
                        'measurement_type' => 'kualitatif',
                        'unit_scope' => 'all',
                    ],
                ],
            ],
        ];

        foreach ($standardsData as $stdData) {
            $category = $categories[$stdData['category_code']];

            $standard = Standard::updateOrCreate(
                [
                    'academic_period_id' => $period->id,
                    'code' => $stdData['code'],
                ],
                [
                    'category_id' => $category->id,
                    'name' => $stdData['name'],
                    'description' => $stdData['description'],
                ]
            );

            foreach ($stdData['indicators'] as $indData) {
                Indicator::updateOrCreate(
                    [
                        'standard_id' => $standard->id,
                        'code' => $indData['code'],
                    ],
                    $indData
                );
            }
        }
    }
}
