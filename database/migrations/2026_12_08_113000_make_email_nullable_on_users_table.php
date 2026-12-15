<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
        });

        DB::table('users')
            ->where('email', 'like', 'nip.%@bakesbangpol.tanahlautkab.go.id')
            ->update(['email' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('users')
            ->whereNull('email')
            ->get()
            ->each(function ($user) {
                $slug = preg_replace('/[\s-]+/', '', (string) ($user->nip ?? $user->id));
                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['email' => "nip.{$slug}@bakesbangpol.tanahlautkab.go.id"]);
            });

        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
        });
    }
};
