<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan_magangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('asal_universitas');
            $table->string('program_studi');
            $table->string('no_whatsapp');
            $table->string('email');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('link_cv');
            $table->string('link_proposal');
            $table->string('status')->default('Pending'); // Pending, Approved, Rejected
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan_magangs');
    }
};
