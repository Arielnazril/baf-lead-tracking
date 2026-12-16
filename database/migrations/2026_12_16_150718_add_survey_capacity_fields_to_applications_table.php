<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('occupation_type', 100)->nullable()->after('address');
            $table->unsignedBigInteger('monthly_income')->nullable()->after('occupation_type');
            $table->unsignedBigInteger('estimated_installment')->nullable()->after('tenor_months');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['occupation_type', 'monthly_income', 'estimated_installment']);
        });
    }
};
