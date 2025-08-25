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
        Schema::create('assesments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skema_id')->constrained('schemas')->onDelete('cascade');
            $table->foreignId('admin_id')->references('id_admin')->on('admin')->onDelete('cascade');
            $table->foreignId('assesor_id')->constrained('assesor')->onDelete('cascade');
            $table->foreignId('asesi_id')->constrained('assesi')->onDelete('cascade');
            $table->date('tanggal_assessment');
            $table->enum('status', ['expired', 'active', 'completed'])->default('active');
            $table->string('tuk'); // Tempat Uji Kompetensi
            $table->text('catatan_asesor')->nullable();
            $table->enum('hasil_asesmen', ['kompeten', 'belum_kompeten'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assesments');
    }
};
