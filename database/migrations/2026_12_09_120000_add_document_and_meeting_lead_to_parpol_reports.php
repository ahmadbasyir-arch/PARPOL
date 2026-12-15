<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parpols', function (Blueprint $table) {
            $table->string('sk3p3_dokumen')->nullable();
        });

        Schema::table('pendidikan_politiks', function (Blueprint $table) {
            $table->string('pemimpin_rapat')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pendidikan_politiks', function (Blueprint $table) {
            $table->dropColumn('pemimpin_rapat');
        });

        Schema::table('parpols', function (Blueprint $table) {
            $table->dropColumn('sk3p3_dokumen');
        });
    }
};
