<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('percobaan', function (Blueprint $table) {
            $table->decimal('tds', 8, 1)->nullable()->change();
            $table->decimal('kekeruhan', 6, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        // Sengaja tidak dikembalikan ke NOT NULL: pembacaan tanpa sensor akan hilang atau jadi 0 palsu.
    }
};
