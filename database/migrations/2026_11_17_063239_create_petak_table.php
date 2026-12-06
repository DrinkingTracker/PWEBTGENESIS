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
        // petak = "slot" penanaman pada peta lahan (contoh kode: A1, B2)
        Schema::create('petak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lahan_id')->constrained('lahan')->cascadeOnDelete();
            $table->string('kode', 10);
            $table->string('baris', 5);
            $table->unsignedInteger('kolom');
            $table->string('blok')->nullable();
            $table->enum('status', ['tersedia', 'dipesan', 'terisi'])->default('tersedia');
            $table->timestamps();

            $table->unique(['lahan_id', 'kode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('petak');
    }
};
