<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('public_id')->unique();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->string('username', 120);
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('paternal_last_name');
            $table->string('maternal_last_name')->nullable();
            $table->string('display_name');
            $table->string('pin_hash')->nullable();
            $table->string('status', 40)->default('active')->index();
            $table->timestamp('last_login_at')->nullable();
            $table->softDeletes();

            $table->unique(['company_id', 'username']);
            $table->unique(['company_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['company_id', 'username']);
            $table->dropUnique(['company_id', 'email']);
            $table->dropConstrainedForeignId('company_id');
            $table->dropUnique(['public_id']);
            $table->dropColumn([
                'public_id',
                'username',
                'first_name',
                'middle_name',
                'paternal_last_name',
                'maternal_last_name',
                'display_name',
                'pin_hash',
                'status',
                'last_login_at',
                'deleted_at',
            ]);
        });
    }
};
