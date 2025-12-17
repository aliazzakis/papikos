<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->unsignedBigInteger('id_sewa');
            $table->string('bulan_tahun', 7); // Format: YYYY-MM
            $table->unsignedInteger('jumlah_bayar');
            $table->string('metode', 50)->default('transfer');
            $table->enum('status', ['pending', 'terkonfirmasi', 'ditolak'])->default('pending');
            $table->string('bukti_transfer', 255)->nullable();
            $table->date('tgl_bayar')->nullable();
            $table->timestamps();

            $table->foreign('id_sewa')->references('id_sewa')->on('sewa_kamars')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
