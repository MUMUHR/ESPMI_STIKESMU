<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_findings', function (Blueprint $table) {
            $table->id();
            $table->string('finding_code', 40)->unique();
            $table->foreignId('audit_assessment_id')->constrained('audit_assessments')->cascadeOnDelete();
            $table->enum('classification', ['mayor', 'minor', 'observasi']);
            $table->text('description');
            $table->text('recommendation');
            $table->enum('status', ['open', 'in_progress', 'closed'])->default('open');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_notes')->nullable();
            $table->timestamps();

            $table->index(['classification', 'status']);
        });

        Schema::create('follow_up_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_finding_id')->unique()->constrained('audit_findings')->cascadeOnDelete();
            $table->text('root_cause');
            $table->text('action_plan');
            $table->string('pic_name', 150);
            $table->date('due_date');
            $table->enum('proof_type', ['file', 'link'])->nullable();
            $table->string('proof_file_path', 255)->nullable();
            $table->string('proof_external_url', 500)->nullable();
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('rtm_archives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->string('title', 200);
            $table->date('meeting_date');
            $table->string('chairperson', 150);
            $table->text('attendees')->nullable();
            $table->text('ami_summary');
            $table->text('strategic_decisions');
            $table->text('improvement_plan');
            $table->string('minutes_file_path', 255)->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100);
            $table->string('subject_type', 100)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('meta')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['subject_type', 'subject_id']);
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('rtm_archives');
        Schema::dropIfExists('follow_up_plans');
        Schema::dropIfExists('audit_findings');
    }
};
