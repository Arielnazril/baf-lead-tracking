<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();
            $table->foreignId('surveyor_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('identity_matched')->default(true);
            $table->string('home_ownership', 40)->default('Milik Sendiri'); // Milik Sendiri, Kontrak/Sewa, Keluarga
            $table->string('job_tenure', 60)->nullable();
            $table->unsignedBigInteger('verified_monthly_income')->default(0);
            $table->unsignedBigInteger('monthly_expenses')->default(0);
            $table->enum('recommendation', ['LAYAK', 'PERTIMBANGAN', 'TIDAK_LAYAK'])->default('LAYAK');
            $table->text('survey_notes');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_reports');
    }
};
