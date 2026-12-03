<?php

use App\Models\Barang;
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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi', 30)->unique();
            $table->foreignIdFor(Barang::class)->constrained();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('nama_penyewa', 100);
            $table->string('no_hp', 20);
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('durasi');
            $table->unsignedInteger('tarif_saat_sewa');
            $table->unsignedBigInteger('total_biaya');
            $table->date('tgl_sewa');
            $table->date('tgl_kembali_rencana');
            $table->date('tgl_kembali_aktual')->nullable();
            $table->enum('status', ['disewa', 'dikembalikan'])->default('disewa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
