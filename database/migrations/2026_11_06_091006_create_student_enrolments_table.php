<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_enrolments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('student_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('admission_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->restrictOnDelete();

            $table->foreignId('campus_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('enrolment_no', 50);

            $table->date('enrolment_date')->nullable();

            $table->string('status', 30)->default('active');

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->unique(
                ['institution_id', 'enrolment_no'],
                'student_enrolments_institution_no_unique'
            );

            $table->unique(
                ['student_id', 'academic_year_id'],
                'student_enrolments_student_year_unique'
            );

            $table->index(['academic_year_id', 'status']);
            $table->index(['campus_id', 'academic_year_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_enrolments');
    }
};
