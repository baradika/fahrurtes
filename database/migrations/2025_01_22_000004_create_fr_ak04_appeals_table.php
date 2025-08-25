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
        Schema::create('fr_ak04_appeals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assesment_id');
            $table->unsignedBigInteger('asesi_id');
            $table->unsignedBigInteger('asesor_id');
            $table->string('nama_asesi');
            $table->string('nama_asesor');
            $table->date('tanggal_banding');
            $table->boolean('proses_banding_dijelaskan')->default(false);
            $table->boolean('diskusi_dengan_asesor')->default(false);
            $table->boolean('melibatkan_pihak_lain')->default(false);
            $table->text('alasan_banding');
            $table->text('tanda_tangan_asesi')->nullable();
            $table->timestamps();

            $table->foreign('assesment_id')->references('id')->on('assesments')->onDelete('cascade');
            $table->foreign('asesi_id')->references('id')->on('assesi')->onDelete('cascade');
            $table->foreign('asesor_id')->references('id')->on('assesor')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fr_ak04_appeals');
    }
};
