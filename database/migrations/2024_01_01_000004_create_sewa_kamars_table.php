<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sewa_kamars', function (Blueprint $table) {
            $table->id('id_sewa');
            $table->unsignedBigInteger('id_penghuni');
            $table->unsignedInteger('no_kamar');
            $table->date('tgl_mulai');
            $table->date('tgl_selesai_rencana');
            $table->unsignedInteger('tarif_bulanan');
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('id_penghuni')->references('id_penghuni')->on('penghunis')->onDelete('cascade');
            $table->foreign('no_kamar')->references('no_kamar')->on('kamars')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sewa_kamars');
    }
};
