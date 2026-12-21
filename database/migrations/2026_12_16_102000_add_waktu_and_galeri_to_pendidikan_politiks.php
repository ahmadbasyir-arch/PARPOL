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
        Schema::table('pendidikan_politiks', function (Blueprint $table) {
            if (!Schema::hasColumn('pendidikan_politiks', 'waktu_mulai')) {
                $table->string('waktu_mulai', 20)->nullable()->after('tanggal_pelaksanaan');
            }
            if (!Schema::hasColumn('pendidikan_politiks', 'waktu_selesai')) {
                $table->string('waktu_selesai', 20)->nullable()->after('waktu_mulai');
            }
            if (!Schema::hasColumn('pendidikan_politiks', 'dokumentasi_galeri')) {
                $table->json('dokumentasi_galeri')->nullable()->after('dokumentasi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendidikan_politiks', function (Blueprint $table) {
            $cols = array_filter(['waktu_mulai', 'waktu_selesai', 'dokumentasi_galeri'], fn ($c) => Schema::hasColumn('pendidikan_politiks', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
