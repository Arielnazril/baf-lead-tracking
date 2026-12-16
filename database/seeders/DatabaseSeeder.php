<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\FinancingProduct;
use App\Models\User;
use App\Services\LeadWorkflowService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ptk = Area::create([
            'name' => 'Pontianak & Sungai Raya',
            'branch_name' => 'BAF Pontianak',
            'branch_address' => 'Jl. H. Rais A. Rachman, RT.003/RW.009, Kel. Sungai Jawi, Kec. Pontianak Kota, Kota Pontianak 78115',
            'code' => 'KALBAR-PTK',
        ]);

        $skw = Area::create([
            'name' => 'Singkawang & Sekitarnya',
            'branch_name' => 'BAF Singkawang',
            'branch_address' => 'Jl. Ahmad Yani No. 3, Kel. Pasiran, Kec. Singkawang Barat, Kota Singkawang 79123',
            'code' => 'KALBAR-SKW',
        ]);

        $sbs = Area::create([
            'name' => 'Sambas & Sekitarnya',
            'branch_name' => 'BAF Sambas',
            'branch_address' => 'Jl. Tabrani, RT.08/RW.04, Kel. Saing Rambi, Kec. Sambas, Kabupaten Sambas 79642',
            'code' => 'KALBAR-SBS',
        ]);

        $sgu = Area::create([
            'name' => 'Sanggau (Kapuas) & Sekitarnya',
            'branch_name' => 'BAF Sanggau',
            'branch_address' => 'Jl. Kom Yos Sudarso No. 11, RT.004/RW.002, Kel. Ilir Kota, Kec. Kapuas, Kabupaten Sanggau 78516',
            'code' => 'KALBAR-SGU',
        ]);

        $ktp = Area::create([
            'name' => 'Sandai & Ketapang',
            'branch_name' => 'BAF Sandai (Ketapang)',
            'branch_address' => 'Jl. Trans Kalimantan / Jl. Indralaya, RT.19/RW.10, Sandai Kanan, Kec. Sandai, Kabupaten Ketapang 78870',
            'code' => 'KALBAR-KTP',
        ]);

        $motorBaru = FinancingProduct::create([
            'name' => 'Pembiayaan Motor Baru',
            'slug' => 'motor-baru',
            'description' => 'Pembiayaan kepemilikan sepeda motor baru dengan skema terencana.',
            'min_tenor' => 12,
            'max_tenor' => 36,
        ]);

        $danaSyariah = FinancingProduct::create([
            'name' => 'BAF Dana Syariah (BPKB)',
            'slug' => 'dana-syariah-bpkb',
            'description' => 'Pembiayaan berbasis prinsip syariah dengan agunan BPKB kendaraan.',
            'min_tenor' => 12,
            'max_tenor' => 36,
        ]);

        $multiguna = FinancingProduct::create([
            'name' => 'Pembiayaan Mobil & Multiguna',
            'slug' => 'mobil-multiguna',
            'description' => 'Solusi pembiayaan kendaraan roda empat maupun kebutuhan multiguna.',
            'min_tenor' => 12,
            'max_tenor' => 48,
        ]);

        $supervisor = User::create([
            'name' => 'Hendra Wijaya (Regional / Branch Supervisor)',
            'email' => 'supervisor@baf-kalbar.test',
            'password' => Hash::make('password123'),
            'role' => 'supervisor',
            'phone' => '081256001100',
            'area_id' => $ptk->id,
        ]);

        $aoPtk = User::create([
            'name' => 'Rizky Pratama (AO Pontianak)',
            'email' => 'ao.pontianak@baf-kalbar.test',
            'password' => Hash::make('password123'),
            'role' => 'ao',
            'phone' => '081256002201',
            'area_id' => $ptk->id,
        ]);

        User::create([
            'name' => 'Dedi Kurniawan (AO Singkawang)',
            'email' => 'ao.singkawang@baf-kalbar.test',
            'password' => Hash::make('password123'),
            'role' => 'ao',
            'phone' => '081256002202',
            'area_id' => $skw->id,
        ]);

        User::create([
            'name' => 'Siti Rahmawati (AO Sambas)',
            'email' => 'ao.sambas@baf-kalbar.test',
            'password' => Hash::make('password123'),
            'role' => 'ao',
            'phone' => '081256002203',
            'area_id' => $sbs->id,
        ]);

        User::create([
            'name' => 'Fajar Nugroho (AO Sanggau)',
            'email' => 'ao.sanggau@baf-kalbar.test',
            'password' => Hash::make('password123'),
            'role' => 'ao',
            'phone' => '081256002204',
            'area_id' => $sgu->id,
        ]);

        User::create([
            'name' => 'Wahyu Hidayat (AO Sandai / Ketapang)',
            'email' => 'ao.sandai@baf-kalbar.test',
            'password' => Hash::make('password123'),
            'role' => 'ao',
            'phone' => '081256002205',
            'area_id' => $ktp->id,
        ]);

        $workflow = app(LeadWorkflowService::class);

        $lead1 = $workflow->createLead([
            'applicant_name' => 'Budi Santoso',
            'applicant_phone' => '085245112233',
            'address' => 'Jl. H. Rais A. Rachman Gg. Melati No. 12',
            'area_id' => $ptk->id,
            'financing_product_id' => $motorBaru->id,
            'estimated_amount' => 23500000,
            'tenor_months' => 24,
        ]);
        $workflow->transitionStatus($lead1, 'FOLLOW_UP', $aoPtk, 'Sudah dihubungi via WA, janji survei besok pagi.');

        $workflow->createLead([
            'applicant_name' => 'Nurhayati',
            'applicant_phone' => '089612345678',
            'address' => 'Jl. Ahmad Yani, Pasiran',
            'area_id' => $skw->id,
            'financing_product_id' => $danaSyariah->id,
            'estimated_amount' => 12000000,
            'tenor_months' => 18,
        ]);

        $workflow->createLead([
            'applicant_name' => 'Mulyadi Saputra',
            'applicant_phone' => '081345678910',
            'address' => 'Jl. Kom Yos Sudarso, Kapuas',
            'area_id' => $sgu->id,
            'financing_product_id' => $multiguna->id,
            'estimated_amount' => 45000000,
            'tenor_months' => 36,
        ]);
    }
}
