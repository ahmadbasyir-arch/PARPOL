<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ebmd_admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('ebmd_assets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('asset_code')->nullable()->unique();
            $table->string('category', 30)->index();
            $table->string('location')->nullable();
            $table->date('tax_due_date')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('ebmd_maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->nullable()->constrained('ebmd_assets')->nullOnDelete();
            $table->string('item_name')->nullable();
            $table->string('reporter_name')->nullable();
            $table->string('reporter_phone', 30)->nullable();
            $table->text('description');
            $table->date('reported_at')->index();
            $table->string('status', 30)->default('menunggu')->index();
            $table->decimal('cost', 14, 2)->default(0);
            $table->string('payment_status', 30)->default('belum_dibayar')->index();
            $table->date('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ebmd_maintenances');
        Schema::dropIfExists('ebmd_assets');
        Schema::dropIfExists('ebmd_admins');
    }
};
