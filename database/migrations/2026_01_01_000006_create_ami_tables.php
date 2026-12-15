<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->date('audit_start_date');
            $table->date('audit_end_date');
            $table->enum('method', ['luring', 'daring', 'hybrid'])->default('luring');
            $table->string('location', 150)->nullable();
            $table->enum('status', ['scheduled', 'in_progress', 'completed'])->default('scheduled');
            $table->timestamp('finalized_at')->nullable();
            $table->foreignId('finalized_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('summary_notes')->nullable();
            $table->timestamps();

            $table->unique(['academic_period_id', 'unit_id']);
        });

        Schema::create('audit_schedule_auditors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_schedule_id')->constrained('audit_schedules')->cascadeOnDelete();
            $table->foreignId('auditor_id')->constrained('users')->cascadeOnDelete();
            $table->enum('role_in_team', ['ketua', 'anggota'])->default('anggota');
            $table->timestamps();

            $table->unique(['audit_schedule_id', 'auditor_id']);
        });

        Schema::create('audit_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_schedule_id')->constrained('audit_schedules')->cascadeOnDelete();
            $table->foreignId('realization_id')->constrained('indicator_realizations')->cascadeOnDelete();
            $table->foreignId('auditor_id')->constrained('users')->restrictOnDelete();
            $table->text('desk_eval_notes')->nullable();
            $table->text('visitation_notes')->nullable();
            $table->decimal('audit_score', 5, 2)->nullable();
            $table->enum('achievement_status', ['melampaui', 'tercapai', 'belum_tercapai']);
            $table->text('recommendation')->nullable();
            $table->timestamp('assessed_at');
            $table->timestamps();

            $table->unique(['audit_schedule_id', 'realization_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_assessments');
        Schema::dropIfExists('audit_schedule_auditors');
        Schema::dropIfExists('audit_schedules');
    }
};
