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
        Schema::create('fr_ak01_consents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assesment_id');
            $table->unsignedBigInteger('assesor_id');
            $table->unsignedBigInteger('assesi_id');
            $table->string('skema_judul');
            $table->string('skema_nomor');
            $table->string('tuk'); // Tempat Uji Kompetensi
            $table->string('nama_asesor');
            $table->string('nama_asesi');
            $table->text('bentuk_bukti_asesmen'); // portofolio, produk, observasi, pertanyaan, dll
            $table->text('tanda_tangan_asesor')->nullable();
            $table->text('tanda_tangan_asesi')->nullable();
            $table->date('tanggal_persetujuan');
            $table->timestamps();

            $table->foreign('assesment_id')->references('id')->on('assesments')->onDelete('cascade');
            $table->foreign('assesor_id')->references('id')->on('assesor')->onDelete('cascade');
            $table->foreign('assesi_id')->references('id')->on('assesi')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fr_ak01_consents');
    }
};
