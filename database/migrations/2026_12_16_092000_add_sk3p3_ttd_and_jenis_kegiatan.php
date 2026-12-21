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
        Schema::table('parpols', function (Blueprint $table) {
            if (!Schema::hasColumn('parpols', 'sk3p3_ttd_foto')) {
                $table->string('sk3p3_ttd_foto')->nullable()->after('sk3p3_dokumen');
            }
        });

        Schema::table('pendidikan_politiks', function (Blueprint $table) {
            if (!Schema::hasColumn('pendidikan_politiks', 'jenis_kegiatan')) {
                $table->string('jenis_kegiatan', 100)->nullable()->after('nama_kegiatan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parpols', function (Blueprint $table) {
            if (Schema::hasColumn('parpols', 'sk3p3_ttd_foto')) {
                $table->dropColumn('sk3p3_ttd_foto');
            }
        });

        Schema::table('pendidikan_politiks', function (Blueprint $table) {
            if (Schema::hasColumn('pendidikan_politiks', 'jenis_kegiatan')) {
                $table->dropColumn('jenis_kegiatan');
            }
        });
    }
};
