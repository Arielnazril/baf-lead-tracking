<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financing_products', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Kredit Motor Baru, Dana Tunai BPKB
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('min_tenor')->default(12);
            $table->unsignedInteger('max_tenor')->default(36);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financing_products');
    }
};
