<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sewa_kamars', function (Blueprint $table) {
            $table->unsignedInteger('total_terbayar')->default(0)->after('tarif_bulanan');
            $table->enum('status_lunas', ['lunas', 'belum_lunas'])->default('belum_lunas')->after('total_terbayar');
        });
    }

    public function down(): void
    {
        Schema::table('sewa_kamars', function (Blueprint $table) {
            $table->dropColumn(['total_terbayar', 'status_lunas']);
        });
    }
};
