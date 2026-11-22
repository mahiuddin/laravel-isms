<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programme_enrolments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('student_enrolment_id')
                ->constrained('student_enrolments')
                ->restrictOnDelete();

            $table->foreignId('education_programme_id')
                ->constrained('education_programmes')
                ->restrictOnDelete();

            $table->string('programme_enrolment_no', 50);

            $table->date('enrolment_date')->nullable();

            $table->string('status', 30)->default('active');

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->unique(
                ['institution_id', 'programme_enrolment_no'],
                'programme_enrolments_institution_no_unique'
            );

            $table->unique(
                ['student_enrolment_id', 'education_programme_id'],
                'programme_enrolments_student_programme_unique'
            );

            $table->index(['education_programme_id', 'status']);
            $table->index(['institution_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programme_enrolments');
    }
};
