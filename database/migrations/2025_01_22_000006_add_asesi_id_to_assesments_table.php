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
        Schema::table('assesments', function (Blueprint $table) {
            $table->foreignId('asesi_id')->after('assesor_id')->constrained('assesi')->onDelete('cascade');
            $table->text('catatan_asesor')->nullable()->after('tuk');
            $table->enum('hasil_asesmen', ['kompeten', 'belum_kompeten'])->nullable()->after('catatan_asesor');
            $table->enum('status', ['expired', 'active', 'completed'])->default('active')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assesments', function (Blueprint $table) {
            $table->dropForeign(['asesi_id']);
            $table->dropColumn(['asesi_id', 'catatan_asesor', 'hasil_asesmen']);
            $table->enum('status', ['expired', 'active'])->change();
        });
    }
};
