<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('agendas')) {
            Schema::dropIfExists('agendas');
        }
    }

    public function down(): void
    {
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->string('nama_agenda');
            $table->date('tanggal');
            $table->time('jam');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }
};
