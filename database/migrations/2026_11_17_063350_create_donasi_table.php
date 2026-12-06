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
        Schema::create('donasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('petak_id')->constrained('petak');

            // isian donatur dari form
            $table->string('nama_donatur');
            $table->unsignedInteger('jumlah_pohon')->default(1);
            $table->decimal('total_biaya', 12, 2);
            $table->text('pesan')->nullable();

            $table->dateTime('tanggal_donasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donasi');
    }
};
