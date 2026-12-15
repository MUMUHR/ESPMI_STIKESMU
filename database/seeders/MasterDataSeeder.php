<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\StandardCategory;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => Role::ADMIN_LPM, 'display_name' => 'Admin / LPM'],
            ['name' => Role::PIMPINAN, 'display_name' => 'Pimpinan'],
            ['name' => Role::AUDITOR, 'display_name' => 'Auditor Internal'],
            ['name' => Role::AUDITEE, 'display_name' => 'Auditee (Prodi / Unit)'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);
        }

        $units = [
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

        foreach ($units as $unit) {
            Unit::updateOrCreate(['code' => $unit['code']], $unit);
        }

        $categories = [
            ['code' => 'SNP-LUARAN', 'name' => 'Standar Nasional Pendidikan: Luaran', 'group_type' => 'sn_dikti', 'sort_order' => 1],
            ['code' => 'SNP-PROSES', 'name' => 'Standar Nasional Pendidikan: Proses', 'group_type' => 'sn_dikti', 'sort_order' => 2],
            ['code' => 'SNP-MASUKAN', 'name' => 'Standar Nasional Pendidikan: Masukan', 'group_type' => 'sn_dikti', 'sort_order' => 3],
            ['code' => 'PENELITIAN', 'name' => 'Standar Penelitian', 'group_type' => 'sn_dikti', 'sort_order' => 4],
            ['code' => 'PKM', 'name' => 'Standar Pengabdian kepada Masyarakat (PkM)', 'group_type' => 'sn_dikti', 'sort_order' => 5],
            ['code' => 'LAMPAUAN', 'name' => 'Standar Lampauan & Non-Akademik (AIK & Tata Kelola)', 'group_type' => 'lampauan', 'sort_order' => 6],
        ];

        foreach ($categories as $category) {
            StandardCategory::updateOrCreate(['code' => $category['code']], $category);
        }

        $adminRole = Role::where('name', Role::ADMIN_LPM)->first();
        $pimpinanRole = Role::where('name', Role::PIMPINAN)->first();
        $auditorRole = Role::where('name', Role::AUDITOR)->first();
        $auditeeRole = Role::where('name', Role::AUDITEE)->first();

        $lpmUnit = Unit::where('code', 'LPM')->first();
        $kepUnit = Unit::where('code', 'KEP-S1')->first();
        $nersUnit = Unit::where('code', 'NERS')->first();

        $users = [
            [
                'role_id' => $adminRole->id,
                'unit_id' => $lpmUnit->id,
                'name' => 'Admin LPM STIKesMu',
                'email' => 'lpm@stikesmu.ac.id',
                'nidn_nip' => '1985010101',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
            [
                'role_id' => $pimpinanRole->id,
                'unit_id' => null,
                'name' => 'Ketua STIKesMu Lhokseumawe',
                'email' => 'pimpinan@stikesmu.ac.id',
                'nidn_nip' => '1978051201',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
            [
                'role_id' => $auditorRole->id,
                'unit_id' => $lpmUnit->id,
                'name' => 'Auditor Internal 1',
                'email' => 'auditor1@stikesmu.ac.id',
                'nidn_nip' => '0112088601',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
            [
                'role_id' => $auditorRole->id,
                'unit_id' => $lpmUnit->id,
                'name' => 'Auditor Internal 2',
                'email' => 'auditor2@stikesmu.ac.id',
                'nidn_nip' => '0115098702',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
            [
                'role_id' => $auditeeRole->id,
                'unit_id' => $kepUnit->id,
                'name' => 'Operator Prodi S1 Ilmu Keperawatan',
                'email' => 'keperawatan@stikesmu.ac.id',
                'nidn_nip' => '0120049001',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
            [
                'role_id' => $auditeeRole->id,
                'unit_id' => $nersUnit->id,
                'name' => 'Operator Prodi Profesi Ners',
                'email' => 'ners@stikesmu.ac.id',
                'nidn_nip' => '0122059102',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}
