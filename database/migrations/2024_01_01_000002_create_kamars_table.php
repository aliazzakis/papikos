<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamars', function (Blueprint $table) {
            $table->unsignedInteger('no_kamar')->primary();
            $table->unsignedTinyInteger('lantai');
            $table->string('tipe', 50);
            $table->unsignedInteger('harga_per_bulan');
            $table->text('fasilitas')->nullable();
            $table->enum('status', ['kosong', 'terisi'])->default('kosong');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};
