<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('terminal_id')->nullable()->constrained('terminals')->cascadeOnDelete();
            $table->string('scope_type', 40)->default('branch');
            $table->unsignedBigInteger('scope_id');
            $table->string('default_price_list', 80)->nullable();
            $table->boolean('allow_split_payment')->default(true);
            $table->boolean('require_pin_for_discounts')->default(true);
            $table->boolean('require_pin_for_cancellations')->default(true);
            $table->string('status', 40)->default('active')->index();
            $table->timestamps();

            $table->unique(['scope_type', 'scope_id']);
            $table->index(['branch_id', 'terminal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_settings');
    }
};
