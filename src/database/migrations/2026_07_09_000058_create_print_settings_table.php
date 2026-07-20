<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('print_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('terminal_id')->nullable()->constrained('terminals')->nullOnDelete();
            $table->foreignId('printer_id')->constrained('printers')->restrictOnDelete();
            $table->string('document_type', 80);
            $table->unsignedSmallInteger('copies')->default(1);
            $table->string('status', 40)->default('active')->index();
            $table->timestamps();

            $table->index(['branch_id', 'document_type']);
            $table->index('printer_id');
            $table->index(['company_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('print_settings');
    }
};
