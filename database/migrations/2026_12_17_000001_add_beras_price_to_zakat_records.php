<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom harga beras per kg pada pencatatan zakat.
     * Dipakai untuk Zakat Fitrah: Total Dibayar = Beras (kg) × Harga beras per kg.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('zakat_records', 'beras_price')) {
            Schema::table('zakat_records', function (Blueprint $table) {
                $table->decimal('beras_price', 14, 2)->nullable()->after('beras_kg');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('zakat_records', 'beras_price')) {
            Schema::table('zakat_records', function (Blueprint $table) {
                $table->dropColumn('beras_price');
            });
        }
    }
};
