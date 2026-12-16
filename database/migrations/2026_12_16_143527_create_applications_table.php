<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 25)->unique(); // Contoh: BAF-PTK-0001
            $table->string('applicant_name');
            $table->string('applicant_phone', 20)->index();
            $table->text('address')->nullable();
            $table->foreignId('area_id')->constrained('areas')->cascadeOnDelete();
            $table->foreignId('financing_product_id')->constrained('financing_products')->cascadeOnDelete();
            $table->foreignId('assigned_ao_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('estimated_amount')->nullable(); // Estimasi dana / harga OTR
            $table->unsignedInteger('tenor_months')->default(24);
            $table->enum('status', [
                'NEW_LEAD',
                'FOLLOW_UP',
                'DOC_VERIFICATION',
                'CREDIT_REVIEW',
                'APPROVED',
                'REJECTED',
            ])->default('NEW_LEAD')->index();
            $table->text('decision_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
