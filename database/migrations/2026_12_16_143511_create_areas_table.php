<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('areas', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Pontianak Kota, Singkawang Barat, Kapuas (Sanggau), Sandai (Ketapang)
            $table->string('branch_name'); // Contoh: BAF Pontianak, BAF Singkawang, BAF Sambas, BAF Sanggau, BAF Sandai (Ketapang)
            $table->string('branch_address')->nullable();
            $table->string('code', 15)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('areas');
    }
};
