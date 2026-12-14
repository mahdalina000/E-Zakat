<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('skm_responses', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->nullable()->after('user_id');
            $table->unsignedTinyInteger('quarter')->nullable()->after('year');
        });

        // Backfill data lama dari created_at (T1: Jan-Mar, T2: Apr-Jun, T3: Jul-Sep, T4: Okt-Des)
        $quarterOf = fn (int $month) => intdiv($month - 1, 3) + 1;
        $rows = DB::table('skm_responses')->whereNull('year')->get(['id', 'created_at']);
        foreach ($rows as $row) {
            if (!$row->created_at) {
                continue;
            }
            $dt = \Illuminate\Support\Carbon::parse($row->created_at);
            DB::table('skm_responses')->where('id', $row->id)->update([
                'year' => (int) $dt->year,
                'quarter' => $quarterOf((int) $dt->month),
            ]);
        }

        // Hapus duplikat (user_id, year, quarter) — pertahankan baris tertua
        $dupes = DB::table('skm_responses')
            ->select('user_id', 'year', 'quarter', DB::raw('MIN(id) as keep_id'))
            ->whereNotNull('year')
            ->groupBy('user_id', 'year', 'quarter')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($dupes as $d) {
            DB::table('skm_responses')
                ->where('user_id', $d->user_id)
                ->where('year', $d->year)
                ->where('quarter', $d->quarter)
                ->where('id', '!=', $d->keep_id)
                ->delete();
        }

        Schema::table('skm_responses', function (Blueprint $table) {
            $table->unique(['user_id', 'year', 'quarter'], 'skm_user_period_unique');
        });
    }

    public function down(): void
    {
        Schema::table('skm_responses', function (Blueprint $table) {
            $table->dropUnique('skm_user_period_unique');
            $table->dropColumn(['year', 'quarter']);
        });
    }
};
