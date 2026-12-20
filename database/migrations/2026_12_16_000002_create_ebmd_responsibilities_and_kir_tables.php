<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ebmd_asset_responsibilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->unique()->constrained('ebmd_assets')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('ebmd_employees')->restrictOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('assigned_at');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['employee_id', 'assigned_at']);
        });

        Schema::create('ebmd_kir_inspections', function (Blueprint $table) {
            $table->id();
            $table->string('document_number', 80)->unique();
            $table->foreignId('room_id')->constrained('ebmd_rooms')->restrictOnDelete();
            $table->foreignId('inspected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('inspection_date')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('ebmd_kir_inspection_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->constrained('ebmd_kir_inspections')->cascadeOnDelete();
            $table->foreignId('asset_id')->nullable()->constrained('ebmd_assets')->nullOnDelete();
            $table->string('asset_code')->nullable();
            $table->string('asset_name');
            $table->string('brand')->nullable();
            $table->string('register_number')->nullable();
            $table->string('condition_before')->nullable();
            $table->boolean('is_checked')->default(false);
            $table->boolean('is_found')->nullable();
            $table->string('condition_after')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['inspection_id', 'asset_code']);
            $table->index(['inspection_id', 'is_checked']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ebmd_kir_inspection_items');
        Schema::dropIfExists('ebmd_kir_inspections');
        Schema::dropIfExists('ebmd_asset_responsibilities');
    }
};
