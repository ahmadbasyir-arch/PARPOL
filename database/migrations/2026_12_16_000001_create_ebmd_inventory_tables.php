<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ebmd_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('code', 80)->unique();
            $table->string('name');
            $table->string('building')->nullable();
            $table->string('floor')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::table('ebmd_assets', function (Blueprint $table) {
            $table->foreignId('room_id')->nullable()->after('location')->constrained('ebmd_rooms')->nullOnDelete();
        });

        Schema::create('ebmd_employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_number', 50)->nullable()->unique();
            $table->string('name');
            $table->string('position')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->foreignId('room_id')->nullable()->constrained('ebmd_rooms')->nullOnDelete();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('ebmd_loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('ebmd_employees')->restrictOnDelete();
            $table->foreignId('asset_id')->constrained('ebmd_assets')->restrictOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('borrowed_at')->index();
            $table->date('due_at')->index();
            $table->date('returned_at')->nullable()->index();
            $table->text('purpose');
            $table->string('status', 30)->default('dipinjam')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('ebmd_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->nullable()->constrained('ebmd_assets')->restrictOnDelete();
            $table->foreignId('loan_id')->nullable()->constrained('ebmd_loans')->restrictOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('document_type', 80);
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ebmd_documents');
        Schema::dropIfExists('ebmd_loans');
        Schema::dropIfExists('ebmd_employees');
        Schema::table('ebmd_assets', function (Blueprint $table) {
            $table->dropConstrainedForeignId('room_id');
        });
        Schema::dropIfExists('ebmd_rooms');
    }
};
