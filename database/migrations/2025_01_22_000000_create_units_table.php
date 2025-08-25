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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schema_id')->constrained('schemas')->onDelete('cascade');
            $table->integer('unit_ke');
            $table->string('kode_unit');
            $table->string('judul_unit');
            $table->timestamps();
            
            $table->unique(['schema_id', 'unit_ke']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
