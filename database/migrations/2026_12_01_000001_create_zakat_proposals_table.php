<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zakat_proposals', function (Blueprint $table) {
            $table->id();
            // Pelapor (user yang mengisi) — nullable agar kompatibel jika anonim
            $table->foreignId('reporter_user_id')->nullable()->constrained('users')->nullOnDelete();

            // Data diri warga yang diusulkan menerima zakat
            $table->string('warga_name');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('description')->nullable(); // kondisi/kebutuhan warga

            $table->string('status', 20)->default('pending'); // pending | verified | rejected
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zakat_proposals');
    }
};
