<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pto_allowances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employment_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pto_type_id')->constrained()->cascadeOnDelete();
            $table->enum('unit', ['hours', 'days'])->default('days');
            $table->decimal('amount', 8, 2); // Total allowance
            $table->enum('period', ['yearly', 'monthly'])->default('yearly');
            $table->decimal('accrual_rate', 8, 2)->nullable(); // Monthly accrual rate
            $table->boolean('allow_rollover')->default(false);
            $table->decimal('max_rollover', 8, 2)->nullable(); // Max rollover amount
            $table->timestamps();

            $table->unique(['employment_type_id', 'pto_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pto_allowances');
    }
};
