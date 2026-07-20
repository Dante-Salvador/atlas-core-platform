<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('room_type_id')->constrained('room_types')->restrictOnDelete();
            $table->string('rate_name');
            $table->decimal('base_amount', 12, 2)->default(0);
            $table->unsignedSmallInteger('included_occupancy')->default(1);
            $table->unsignedSmallInteger('max_occupancy')->default(1);
            $table->decimal('extra_person_amount', 12, 2)->default(0);
            $table->unsignedSmallInteger('max_extra_persons')->default(0);
            $table->decimal('iva_rate', 5, 2)->default(0);
            $table->decimal('lodging_tax_rate', 5, 2)->default(0);
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->string('status', 40)->default('active')->index();
            $table->timestamps();

            $table->index('room_type_id');
            $table->index('branch_id');
            $table->index(['company_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_rates');
    }
};
