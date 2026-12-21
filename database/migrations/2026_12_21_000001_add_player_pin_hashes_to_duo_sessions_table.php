<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('duo_sessions', function (Blueprint $table) {
            $table->string('pin_a_hash')->nullable();
            $table->string('pin_b_hash')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('duo_sessions', function (Blueprint $table) {
            $table->dropColumn(['pin_a_hash', 'pin_b_hash']);
        });
    }
};
