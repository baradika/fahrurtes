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
        Schema::create('fr_ak02_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assesment_id');
            $table->unsignedBigInteger('unit_id');
            $table->string('kode_unit');
            $table->string('judul_unit');
            $table->enum('jenis_bukti', ['observasi', 'portofolio', 'wawancara', 'lisan', 'tertulis', 'proyek_kerja', 'lainnya']);
            $table->enum('rekomendasi', ['kompeten', 'belum_kompeten']);
            $table->text('tindak_lanjut')->nullable();
            $table->text('komentar_asesor')->nullable();
            $table->text('tanda_tangan_asesi')->nullable();
            $table->text('tanda_tangan_asesor')->nullable();
            $table->date('tanggal_asesmen');
            $table->timestamps();

            $table->foreign('assesment_id')->references('id')->on('assesments')->onDelete('cascade');
            $table->foreign('unit_id')->references('id')->on('units')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fr_ak02_records');
    }
};
