<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sensor DHT11 (udara sekitar alat). Null = pembacaan lama atau DHT11 tidak terbaca.
        Schema::table('percobaan', function (Blueprint $table) {
            $table->decimal('suhu_ruang', 4, 1)->nullable()->after('suhu');
            $table->decimal('kelembapan', 4, 1)->nullable()->after('suhu_ruang');
        });
    }

    public function down(): void
    {
        Schema::table('percobaan', function (Blueprint $table) {
            $table->dropColumn(['suhu_ruang', 'kelembapan']);
        });
    }
};
