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
        $ptkKota = Area::create(['name' => 'Pontianak Kota', 'code' => 'PTK-KT']);
        $ptkBarat = Area::create(['name' => 'Pontianak Barat', 'code' => 'PTK-BR']);
        $ptkTimur = Area::create(['name' => 'Pontianak Timur & Utara', 'code' => 'PTK-TU']);
        $sungaiRaya = Area::create(['name' => 'Sungai Raya (Kubu Raya)', 'code' => 'KBR-SR']);

        $motorBaru = FinancingProduct::create([
            'name' => 'Kredit Motor Baru Yamaha',
            'slug' => 'motor-baru',
            'description' => 'Pembiayaan kepemilikan sepeda motor baru dengan proses cepat.',
            'min_tenor' => 12,
            'max_tenor' => 36,
        ]);

        $danaTunai = FinancingProduct::create([
            'name' => 'BAF Dana Syariah (Jaminan BPKB)',
            'slug' => 'dana-tunai-bpkb',
            'description' => 'Pembiayaan multiguna dengan jaminan BPKB motor.',
            'min_tenor' => 12,
            'max_tenor' => 36,
        ]);

        $supervisor = User::create([
            'name' => 'Hendra Wijaya (Supervisor)',
            'email' => 'supervisor@baf-ptk.test',
            'password' => Hash::make('password123'),
            'role' => 'supervisor',
            'phone' => '081256001100',
            'area_id' => $ptkKota->id,
        ]);

        $ao1 = User::create([
            'name' => 'Rizky Pratama (AO Kota)',
            'email' => 'ao.kota@baf-ptk.test',
            'password' => Hash::make('password123'),
            'role' => 'ao',
            'phone' => '081256002201',
            'area_id' => $ptkKota->id,
        ]);

        $ao2 = User::create([
            'name' => 'Dedi Kurniawan (AO Barat)',
            'email' => 'ao.barat@baf-ptk.test',
            'password' => Hash::make('password123'),
            'role' => 'ao',
            'phone' => '081256002202',
            'area_id' => $ptkBarat->id,
        ]);

        User::create([
            'name' => 'Siti Rahmawati (AO Timur & Sungai Raya)',
            'email' => 'ao.timur@baf-ptk.test',
            'password' => Hash::make('password123'),
            'role' => 'ao',
            'phone' => '081256002203',
            'area_id' => $ptkTimur->id,
        ]);

        User::create([
            'name' => 'Fajar Nugroho (AO Sungai Raya)',
            'email' => 'ao.sungairaya@baf-ptk.test',
            'password' => Hash::make('password123'),
            'role' => 'ao',
            'phone' => '081256002204',
            'area_id' => $sungaiRaya->id,
        ]);

        $workflow = app(LeadWorkflowService::class);

        $lead1 = $workflow->createLead([
            'applicant_name' => 'Budi Santoso',
            'applicant_phone' => '085245112233',
            'address' => 'Jl. H. Rais A. Rachman Gg. Melati No. 12',
            'area_id' => $ptkKota->id,
            'financing_product_id' => $motorBaru->id,
            'estimated_amount' => 23500000,
            'tenor_months' => 24,
        ]);
        $workflow->transitionStatus($lead1, 'FOLLOW_UP', $ao1, 'Sudah dihubungi via WA, janji survei besok pukul 10.00 WIB.');

        $workflow->createLead([
            'applicant_name' => 'Nurhayati',
            'applicant_phone' => '089612345678',
            'address' => 'Jl. Kom Yos Sudarso, Jeruju',
            'area_id' => $ptkBarat->id,
            'financing_product_id' => $danaTunai->id,
            'estimated_amount' => 8000000,
            'tenor_months' => 18,
        ]);
    }
}
