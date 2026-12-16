<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Perluas enum zakat_type pada zakat_records agar mendukung
     * zakat penghasilan, pertanian, dan perdagangan
     * (sebelumnya hanya fitrah, maal, fidyah, infak_sedekah, wariq).
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("
            ALTER TABLE zakat_records
            MODIFY COLUMN zakat_type
            ENUM('zakat_fitrah','zakat_maal','fidyah','infak_sedekah','wariq','zakat_penghasilan','zakat_pertanian','zakat_perdagangan') NOT NULL
        ");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("
            ALTER TABLE zakat_records
            MODIFY COLUMN zakat_type
            ENUM('zakat_fitrah','zakat_maal','fidyah','infak_sedekah','wariq') NOT NULL
        ");
    }
};
