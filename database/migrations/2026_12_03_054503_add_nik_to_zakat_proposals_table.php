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
        Schema::table('zakat_proposals', function (Blueprint $table) {
            $table->string('nik', 16)->nullable()->after('warga_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('zakat_proposals', function (Blueprint $table) {
            $table->dropColumn('nik');
        });
    }
};
