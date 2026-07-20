<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fiscal_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('internal_series', 40);
            $table->unsignedBigInteger('next_internal_number')->default(1);
            $table->string('tax_regime', 80)->nullable();
            $table->string('status', 40)->default('active')->index();
            $table->timestamps();

            $table->unique(['branch_id', 'internal_series']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fiscal_settings');
    }
};
