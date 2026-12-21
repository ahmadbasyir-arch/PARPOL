<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ebmd_maintenances', function (Blueprint $table) {
            $table->string('account_code', 80)->nullable();
            $table->decimal('quantity', 12, 2)->nullable();
            $table->decimal('unit_price', 14, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ebmd_maintenances', function (Blueprint $table) {
            $table->dropColumn(['account_code', 'quantity', 'unit_price']);
        });
    }
};
