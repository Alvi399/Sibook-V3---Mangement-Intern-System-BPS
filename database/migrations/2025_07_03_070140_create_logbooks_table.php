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
        Schema::create('logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('pembina_id')->nullable();
            $table->foreignId('petugas_id')->nullable();
            $table->enum('jenis_kegiatan', ['Humas', 'Distribusi', 'IPDS', 'Nerwilis', 'Sosial', 'Produksi']);
            $table->date('tanggal_pengerjaan');
            $table->time('jam_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->text('deskripsi_kegiatan')->nullable();
            $table->enum('status', ['Belum Selesai', 'Selesai'])->default('Belum Selesai');
            $table->boolean('is_selesai')->default(false);
            $table->string('link_bukti_dukung')->nullable();
            $table->string('gsbpm')->nullable();
            $table->foreignId('parent_logbook_id')->nullable()->constrained('logbooks')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logbooks');
    }
};
