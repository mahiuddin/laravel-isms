<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teaching_assignment_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('teaching_assignment_id')
                ->nullable()
                ->constrained('teaching_assignments')
                ->nullOnDelete();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('teacher_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('class_section_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('subject_id')
                ->constrained()
                ->restrictOnDelete();

            $table->date('assigned_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active');

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('changed_at');
            $table->timestamps();

            $table->index(['institution_id', 'changed_at']);
            $table->index(['class_section_id', 'subject_id']);
            $table->index('teacher_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teaching_assignment_histories');
    }
};