<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standard_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->enum('group_type', ['sn_dikti', 'lampauan'])->default('sn_dikti');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('standards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('standard_categories')->restrictOnDelete();
            $table->string('code', 30);
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->unsignedBigInteger('source_standard_id')->nullable();
            $table->timestamps();

            $table->unique(['academic_period_id', 'code']);
        });

        Schema::create('indicators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('standard_id')->constrained('standards')->cascadeOnDelete();
            $table->string('code', 30);
            $table->text('statement');
            $table->text('indicator_text');
            $table->string('target_value', 100);
            $table->string('unit_measure', 50)->nullable();
            $table->enum('measurement_type', ['kuantitatif', 'kualitatif'])->default('kuantitatif');
            $table->decimal('weight', 5, 2)->default(1.00);
            $table->enum('unit_scope', ['all', 'prodi_only', 'specific'])->default('all');
            $table->unsignedBigInteger('source_indicator_id')->nullable();
            $table->timestamps();

            $table->index(['standard_id', 'code']);
        });

        Schema::create('indicator_unit', function (Blueprint $table) {
            $table->foreignId('indicator_id')->constrained('indicators')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();

            $table->primary(['indicator_id', 'unit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indicator_unit');
        Schema::dropIfExists('indicators');
        Schema::dropIfExists('standards');
        Schema::dropIfExists('standard_categories');
    }
};
