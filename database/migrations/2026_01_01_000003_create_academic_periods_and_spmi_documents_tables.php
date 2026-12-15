<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_periods', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('cycle_stage', ['draft', 'pelaksanaan', 'evaluasi', 'pengendalian', 'selesai'])->default('draft');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('spmi_documents', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('title', 200);
            $table->enum('category', ['kebijakan', 'manual', 'standar', 'formulir']);
            $table->string('version', 20)->default('1.0');
            $table->unsignedSmallInteger('effective_year');
            $table->enum('status', ['berlaku', 'kedaluwarsa'])->default('berlaku');
            $table->enum('storage_type', ['file', 'link'])->default('file');
            $table->string('file_path', 255)->nullable();
            $table->string('external_url', 500)->nullable();
            $table->text('description')->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['category', 'effective_year', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spmi_documents');
        Schema::dropIfExists('academic_periods');
    }
};
