<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indicator_realizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('indicator_id')->constrained('indicators')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('realization_value', 150)->nullable();
            $table->text('narrative')->nullable();
            $table->enum('submission_status', ['draft', 'submitted'])->default('draft');
            $table->enum('self_eval_status', ['melampaui', 'tercapai', 'belum_tercapai'])->nullable();
            $table->decimal('self_eval_score', 5, 2)->nullable();
            $table->text('self_eval_notes')->nullable();
            $table->timestamp('self_eval_submitted_at')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['academic_period_id', 'indicator_id', 'unit_id'], 'realization_period_indicator_unit_unique');
        });

        Schema::create('evidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('realization_id')->constrained('indicator_realizations')->cascadeOnDelete();
            $table->string('title', 200);
            $table->enum('evidence_type', ['file', 'link']);
            $table->string('file_path', 255)->nullable();
            $table->string('file_name', 255)->nullable();
            $table->unsignedInteger('file_size')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->string('external_url', 500)->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidences');
        Schema::dropIfExists('indicator_realizations');
    }
};
