<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Revert status "ontime" ke "Tepat Waktu" karena sistem mendeteksi string case-sensitive "Tepat Waktu"
        DB::table('presensis')->where('status_datang', 'ontime')->update(['status_datang' => 'Tepat Waktu']);
        DB::table('presensis')->where('status_pulang', 'ontime')->update(['status_pulang' => 'Tepat Waktu']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No down migration needed since 'Tepat Waktu' is the app's default constant format
    }
};
