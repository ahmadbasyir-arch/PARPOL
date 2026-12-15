<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ebmd_assets', function (Blueprint $table) {
            $table->string('inventory_number')->nullable()->index();
            $table->string('account_code')->nullable()->index();
            $table->string('register_number')->nullable();
            $table->string('brand')->nullable();
            $table->string('size')->nullable();
            $table->string('material')->nullable();
            $table->unsignedSmallInteger('purchase_year')->nullable();
            $table->string('factory_number')->nullable();
            $table->string('chassis_number')->nullable();
            $table->string('engine_number')->nullable();
            $table->string('plate_number')->nullable();
            $table->string('bpkb_number')->nullable();
            $table->string('origin')->nullable();
            $table->decimal('acquisition_value', 16, 2)->nullable();
            $table->text('notes')->nullable();
            $table->string('location_code')->nullable();
            $table->string('pemda_id')->nullable()->index();
            $table->string('condition_status')->nullable()->index();
            $table->string('balance_status')->nullable();
            $table->string('asset_type_code')->nullable();
            $table->string('unit_name')->nullable();
            $table->string('sub_unit_name')->nullable();
            $table->string('combined_id')->nullable();
            $table->decimal('balance_value', 16, 2)->nullable();
            $table->string('type_id')->nullable();
            $table->string('room_code')->nullable()->index();
            $table->date('acquisition_date')->nullable();
            $table->boolean('is_active')->default(true)->index();
        });
    }

    public function down(): void
    {
        Schema::table('ebmd_assets', function (Blueprint $table) {
            $table->dropColumn([
                'inventory_number',
                'account_code',
                'register_number',
                'brand',
                'size',
                'material',
                'purchase_year',
                'factory_number',
                'chassis_number',
                'engine_number',
                'plate_number',
                'bpkb_number',
                'origin',
                'acquisition_value',
                'notes',
                'location_code',
                'pemda_id',
                'condition_status',
                'balance_status',
                'asset_type_code',
                'unit_name',
                'sub_unit_name',
                'combined_id',
                'balance_value',
                'type_id',
                'room_code',
                'acquisition_date',
                'is_active',
            ]);
        });
    }
};
