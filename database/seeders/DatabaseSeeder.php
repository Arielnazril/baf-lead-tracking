<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\FinancingProduct;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ptk = Area::updateOrCreate(
            ['code' => 'KALBAR-PTK'],
            [
                'name' => 'Pontianak & Sungai Raya',
                'branch_name' => 'BAF Pontianak',
                'branch_address' => 'Jl. H. Rais A. Rachman, RT.003/RW.009, Kel. Sungai Jawi, Kec. Pontianak Kota, Kota Pontianak 78115',
            ]
        );

        $skw = Area::updateOrCreate(
            ['code' => 'KALBAR-SKW'],
            [
                'name' => 'Singkawang & Sekitarnya',
                'branch_name' => 'BAF Singkawang',
                'branch_address' => 'Jl. Ahmad Yani No. 3, Kel. Pasiran, Kec. Singkawang Barat, Kota Singkawang 79123',
            ]
        );

        $sbs = Area::updateOrCreate(
            ['code' => 'KALBAR-SBS'],
            [
                'name' => 'Sambas & Sekitarnya',
                'branch_name' => 'BAF Sambas',
                'branch_address' => 'Jl. Tabrani, RT.08/RW.04, Kel. Saing Rambi, Kec. Sambas, Kabupaten Sambas 79642',
            ]
        );

        $sgu = Area::updateOrCreate(
            ['code' => 'KALBAR-SGU'],
            [
                'name' => 'Sanggau (Kapuas) & Sekitarnya',
                'branch_name' => 'BAF Sanggau',
                'branch_address' => 'Jl. Kom Yos Sudarso No. 11, RT.004/RW.002, Kel. Ilir Kota, Kec. Kapuas, Kabupaten Sanggau 78516',
            ]
        );

        $ktp = Area::updateOrCreate(
            ['code' => 'KALBAR-KTP'],
            [
                'name' => 'Sandai & Ketapang',
                'branch_name' => 'BAF Sandai (Ketapang)',
                'branch_address' => 'Jl. Trans Kalimantan / Jl. Indralaya, RT.19/RW.10, Sandai Kanan, Kec. Sandai, Kabupaten Ketapang 78870',
            ]
        );

        FinancingProduct::updateOrCreate(
            ['slug' => 'motor-baru'],
            [
                'name' => 'Pembiayaan Motor Baru',
                'description' => 'Pembiayaan kepemilikan sepeda motor baru dengan skema terencana.',
                'min_tenor' => 12,
                'max_tenor' => 36,
            ]
        );

        FinancingProduct::updateOrCreate(
            ['slug' => 'dana-syariah-bpkb'],
            [
                'name' => 'BAF Dana Syariah (BPKB)',
                'description' => 'Pembiayaan berbasis prinsip syariah dengan agunan BPKB kendaraan.',
                'min_tenor' => 12,
                'max_tenor' => 36,
            ]
        );

        FinancingProduct::updateOrCreate(
            ['slug' => 'mobil-multiguna'],
            [
                'name' => 'Pembiayaan Mobil & Multiguna',
                'description' => 'Solusi pembiayaan kendaraan roda empat maupun kebutuhan multiguna.',
                'min_tenor' => 12,
                'max_tenor' => 48,
            ]
        );

        $staffAccounts = [
            [
                'employee_code' => 'BAF-SPV-001',
                'name' => 'Hendra Wijaya',
                'email' => 'supervisor@baf-kalbar.test',
                'role' => 'supervisor',
                'phone' => '081256001100',
                'area_id' => $ptk->id,
            ],
            [
                'employee_code' => 'BAF-AO-101',
                'name' => 'Rizky Pratama',
                'email' => 'ao.pontianak@baf-kalbar.test',
                'role' => 'ao',
                'phone' => '081256002201',
                'area_id' => $ptk->id,
            ],
            [
                'employee_code' => 'BAF-AO-102',
                'name' => 'Dedi Kurniawan',
                'email' => 'ao.singkawang@baf-kalbar.test',
                'role' => 'ao',
                'phone' => '081256002202',
                'area_id' => $skw->id,
            ],
            [
                'employee_code' => 'BAF-AO-103',
                'name' => 'Siti Rahmawati',
                'email' => 'ao.sambas@baf-kalbar.test',
                'role' => 'ao',
                'phone' => '081256002203',
                'area_id' => $sbs->id,
            ],
            [
                'employee_code' => 'BAF-AO-104',
                'name' => 'Fajar Nugroho',
                'email' => 'ao.sanggau@baf-kalbar.test',
                'role' => 'ao',
                'phone' => '081256002204',
                'area_id' => $sgu->id,
            ],
            [
                'employee_code' => 'BAF-AO-105',
                'name' => 'Wahyu Hidayat',
                'email' => 'ao.sandai@baf-kalbar.test',
                'role' => 'ao',
                'phone' => '081256002205',
                'area_id' => $ktp->id,
            ],
        ];

        foreach ($staffAccounts as $staff) {
            User::updateOrCreate(
                ['email' => $staff['email']],
                [
                    'employee_code' => $staff['employee_code'],
                    'name' => $staff['name'],
                    'password' => Hash::make('password123'),
                    'role' => $staff['role'],
                    'phone' => $staff['phone'],
                    'area_id' => $staff['area_id'],
                    'is_active' => true,
                ]
            );
        }
    }
}
