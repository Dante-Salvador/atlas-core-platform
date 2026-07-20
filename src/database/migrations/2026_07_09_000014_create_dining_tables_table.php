<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dining_tables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('floor_id')->constrained('floors')->restrictOnDelete();
            $table->string('code', 80);
            $table->string('name');
            $table->unsignedSmallInteger('capacity')->default(1);
            $table->string('status', 40)->default('available')->index();
            $table->unsignedBigInteger('current_order_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['branch_id', 'code']);
            $table->index('floor_id');
            $table->index('current_order_id');
            $table->index(['company_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dining_tables');
    }
};
