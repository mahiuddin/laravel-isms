
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_teacher_assignment_histories', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('class_teacher_assignment_id')->nullable();

            $table->foreign(
                'class_teacher_assignment_id',
                'ctah_assignment_fk'
            )
                ->references('id')
                ->on('class_teacher_assignments')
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

            $table->date('assigned_date')->nullable();

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('changed_at');

            $table->timestamps();

            // Explicit short index names (MySQL 64-character limit)
            $table->index(
                ['institution_id', 'changed_at'],
                'ctah_institution_changed_idx'
            );

            $table->index(
                'class_section_id',
                'ctah_section_idx'
            );

            $table->index(
                'teacher_id',
                'ctah_teacher_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_teacher_assignment_histories');
    }
};
