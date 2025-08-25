<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fr_ak05_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assesment_id');
            $table->unsignedBigInteger('asesor_id');
            $table->text('daftar_asesi'); // JSON array of asesi names
            $table->enum('rekomendasi', ['Kompeten', 'Belum Kompeten']);
            $table->text('unit_kompetensi_bk')->nullable(); // JSON array of BK units (kode & judul)
            $table->text('aspek_positif')->nullable();
            $table->text('aspek_negatif')->nullable();
            $table->boolean('penolakan_hasil_asesmen')->default(false);
            $table->text('saran_perbaikan')->nullable();
            $table->text('tanda_tangan_asesor')->nullable();
            $table->string('no_registrasi_asesor');
            $table->date('tanggal_laporan');
            $table->timestamps();

            $table->foreign('assesment_id')->references('id')->on('assesments')->onDelete('cascade');
            $table->foreign('asesor_id')->references('id')->on('assesor')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fr_ak05_reports');
    }
};
