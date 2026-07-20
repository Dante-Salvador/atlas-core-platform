<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_status_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->string('previous_status', 40)->nullable();
            $table->string('new_status', 40);
            $table->foreignId('previous_hotel_status_id')->nullable()->constrained('hotel_statuses')->nullOnDelete();
            $table->foreignId('new_hotel_status_id')->nullable()->constrained('hotel_statuses')->nullOnDelete();
            $table->text('reason')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('authorized_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('changed_at')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index('room_id');
            $table->index('new_status');
            $table->index('new_hotel_status_id');
            $table->index('changed_at');
            $table->index('changed_by');
            $table->index('authorized_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_status_history');
    }
};
