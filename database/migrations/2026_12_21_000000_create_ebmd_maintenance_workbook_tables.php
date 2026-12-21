<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ebmd_maintenance_workbook_imports', function (Blueprint $table) {
            $table->id();
            $table->string('source_filename');
            $table->string('source_sha256', 64)->unique();
            $table->unsignedInteger('sheet_count');
            $table->unsignedInteger('source_row_count');
            $table->unsignedInteger('maintenance_entry_count');
            $table->timestamp('imported_at');
            $table->timestamps();
        });

        Schema::create('ebmd_maintenance_workbook_sheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('import_id')->constrained('ebmd_maintenance_workbook_imports')->cascadeOnDelete();
            $table->unsignedInteger('source_sheet_id');
            $table->string('sheet_name');
            $table->string('report_type', 30);
            $table->unsignedSmallInteger('fiscal_year')->nullable();
            $table->text('period_label')->nullable();
            $table->string('program_code')->nullable();
            $table->text('program_name')->nullable();
            $table->string('activity_code')->nullable();
            $table->text('activity_name')->nullable();
            $table->string('sub_activity_code')->nullable();
            $table->text('sub_activity_name')->nullable();
            $table->timestamps();
            $table->unique(['import_id', 'sheet_name']);
            $table->index(['report_type', 'fiscal_year']);
        });

        Schema::create('ebmd_maintenance_workbook_source_rows', function (Blueprint $table) {
            $table->foreignId('sheet_id')->constrained('ebmd_maintenance_workbook_sheets')->cascadeOnDelete();
            $table->unsignedInteger('row_number');
            $table->json('cells_json');
            $table->json('formulas_json');
            $table->timestamps();
            $table->primary(['sheet_id', 'row_number']);
        });

        Schema::create('ebmd_maintenance_workbook_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sheet_id')->constrained('ebmd_maintenance_workbook_sheets')->cascadeOnDelete();
            $table->unsignedInteger('source_row');
            $table->string('row_type', 20);
            $table->string('account_code')->nullable();
            $table->text('description')->nullable();
            $table->decimal('dpa_volume', 18, 4)->nullable();
            $table->string('dpa_unit')->nullable();
            $table->decimal('dpa_unit_price', 18, 2)->nullable();
            $table->decimal('dpa_amount', 18, 2)->nullable();
            $table->string('asset_code')->nullable();
            $table->string('asset_register_number')->nullable();
            $table->text('asset_name')->nullable();
            $table->text('asset_location')->nullable();
            $table->string('asset_brand')->nullable();
            $table->text('asset_specification')->nullable();
            $table->string('maintenance_type')->nullable();
            $table->text('service_provider')->nullable();
            $table->string('receipt_spk_number')->nullable();
            $table->string('receipt_spk_date')->nullable();
            $table->string('bku_receipt_number')->nullable();
            $table->string('bku_receipt_date')->nullable();
            $table->string('spm_number')->nullable();
            $table->string('spm_date')->nullable();
            $table->string('sp2d_number')->nullable();
            $table->string('sp2d_date')->nullable();
            $table->decimal('realized_volume', 18, 4)->nullable();
            $table->string('realized_unit')->nullable();
            $table->decimal('realized_unit_price', 18, 2)->nullable();
            $table->decimal('realized_amount', 18, 2)->nullable();
            $table->text('notes')->nullable();
            $table->json('cells_json');
            $table->timestamps();
            $table->unique(['sheet_id', 'source_row']);
            $table->index(['sheet_id', 'row_type']);
            $table->index('account_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ebmd_maintenance_workbook_entries');
        Schema::dropIfExists('ebmd_maintenance_workbook_source_rows');
        Schema::dropIfExists('ebmd_maintenance_workbook_sheets');
        Schema::dropIfExists('ebmd_maintenance_workbook_imports');
    }
};
