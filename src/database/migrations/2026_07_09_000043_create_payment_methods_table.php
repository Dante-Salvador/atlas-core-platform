<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->string('code', 80);
            $table->string('name');
            $table->string('method_type', 40);
            $table->boolean('requires_reference')->default(false);
            $table->boolean('requires_cash_session')->default(true);
            $table->string('status', 40)->default('active')->index();
            $table->timestamps();

            $table->unique(['company_id', 'code']);
            $table->index('method_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
