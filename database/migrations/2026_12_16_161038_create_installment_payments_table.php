<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('installment_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('installment_number')->default(1);
            $table->string('contract_number', 50)->nullable();
            $table->string('payment_channel', 60); // Virtual Account, Kantor Cabang BAF, Gerai Retail, Transfer
            $table->string('payment_reference', 80)->nullable();
            $table->unsignedBigInteger('amount_paid');
            $table->date('paid_at');
            $table->string('note', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('installment_payments');
    }
};
