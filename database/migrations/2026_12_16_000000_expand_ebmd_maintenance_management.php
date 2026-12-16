<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ebmd_assets', function (Blueprint $table) {
            $table->string('vehicle_type', 30)->nullable()->index();
            $table->string('plate_number', 20)->nullable()->index();
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->unsignedSmallInteger('asset_year')->nullable();
            $table->string('chassis_number')->nullable();
            $table->string('engine_number')->nullable();
            $table->string('responsible_person')->nullable();
            $table->string('condition_status', 30)->nullable();
        });

        Schema::table('ebmd_maintenances', function (Blueprint $table) {
            $table->string('service_type')->nullable();
            $table->text('complaint')->nullable();
            $table->text('action_taken')->nullable();
            $table->string('technician')->nullable();
            $table->string('bku_number')->nullable()->index();
            $table->string('receipt_number')->nullable();
            $table->string('receipt_path')->nullable();
        });

        Schema::create('ebmd_fuel_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('ebmd_assets')->cascadeOnDelete();
            $table->date('filled_at')->index();
            $table->string('fuel_type', 60);
            $table->decimal('liters', 10, 2);
            $table->decimal('cost', 14, 2);
            $table->string('bku_number')->nullable()->index();
            $table->string('receipt_number')->nullable();
            $table->string('receipt_path')->nullable();
            $table->string('payment_status', 30)->default('belum_dibayar')->index();
            $table->date('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ebmd_vehicle_taxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('ebmd_assets')->cascadeOnDelete();
            $table->string('tax_type', 60);
            $table->date('due_date')->index();
            $table->date('paid_at')->nullable();
            $table->decimal('amount', 14, 2);
            $table->string('bku_number')->nullable()->index();
            $table->string('receipt_number')->nullable();
            $table->string('receipt_path')->nullable();
            $table->string('payment_status', 30)->default('belum_dibayar')->index();
            $table->timestamps();
        });

        Schema::create('ebmd_bku_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('bku_number')->unique();
            $table->date('transaction_date')->index();
            $table->text('description');
            $table->string('expense_category', 60)->index();
            $table->foreignId('asset_id')->nullable()->constrained('ebmd_assets')->nullOnDelete();
            $table->decimal('amount', 14, 2);
            $table->string('receipt_number')->nullable();
            $table->string('receipt_path')->nullable();
            $table->string('payment_status', 30)->default('belum_dibayar')->index();
            $table->date('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ebmd_bku_transactions');
        Schema::dropIfExists('ebmd_vehicle_taxes');
        Schema::dropIfExists('ebmd_fuel_logs');

        Schema::table('ebmd_maintenances', function (Blueprint $table) {
            $table->dropIndex(['bku_number']);
            $table->dropColumn([
                'service_type',
                'complaint',
                'action_taken',
                'technician',
                'bku_number',
                'receipt_number',
                'receipt_path',
            ]);
        });

        Schema::table('ebmd_assets', function (Blueprint $table) {
            $table->dropIndex(['vehicle_type']);
            $table->dropIndex(['plate_number']);
            $table->dropColumn([
                'vehicle_type',
                'plate_number',
                'brand',
                'model',
                'asset_year',
                'chassis_number',
                'engine_number',
                'responsible_person',
                'condition_status',
            ]);
        });
    }
};
