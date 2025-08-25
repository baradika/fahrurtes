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
        Schema::create('fr_ak03_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assesment_id');
            $table->unsignedBigInteger('asesi_id');
            $table->boolean('proses_asesmen_dijelaskan')->default(false);
            $table->boolean('dapat_menilai_diri')->default(false);
            $table->boolean('diskusi_dengan_asesor')->default(false);
            $table->boolean('kesempatan_demonstrasi')->default(false);
            $table->boolean('feedback_hasil')->default(false);
            $table->boolean('kerahasiaan')->default(false);
            $table->text('catatan_tambahan')->nullable();
            $table->date('tanggal_feedback');
            $table->timestamps();

            $table->foreign('assesment_id')->references('id')->on('assesments')->onDelete('cascade');
            $table->foreign('asesi_id')->references('id')->on('assesi')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fr_ak03_feedbacks');
    }
};
