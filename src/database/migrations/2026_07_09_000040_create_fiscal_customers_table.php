<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fiscal_customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->string('tax_id', 40);
            $table->string('legal_name');
            $table->string('tax_regime', 80)->nullable();
            $table->string('cfdi_use', 40)->nullable();
            $table->string('fiscal_zip_code', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('status', 40)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'tax_id']);
            $table->index('legal_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fiscal_customers');
    }
};
