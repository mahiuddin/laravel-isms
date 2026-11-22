<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_teacher_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('teacher_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('class_section_id')
                ->constrained()
                ->restrictOnDelete();

            $table->date('assigned_date')->nullable();

            $table->text('remarks')->nullable();

            $table->timestamps();

            // One class teacher per class section.
            $table->unique(
                'class_section_id',
                'class_teacher_assignments_section_unique'
            );

            $table->index(['teacher_id', 'institution_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_teacher_assignments');
    }
};