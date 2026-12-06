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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donasi_id')->unique()->constrained('donasi')->cascadeOnDelete();
            $table->foreignId('metode_pembayaran_id')->constrained('metode_pembayaran');
            $table->decimal('jumlah', 12, 2);
            $table->string('bukti_pembayaran');
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');

            // diisi saat admin memverifikasi bukti pembayaran
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('admin')->nullOnDelete();
            $table->dateTime('diverifikasi_pada')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
