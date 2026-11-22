<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('campus_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('student_id')
                ->unique()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->restrictOnDelete();

            $table->string('admission_no', 50);

            $table->date('application_date')->nullable();
            $table->date('admission_date')->nullable();

            $table->string('admission_type', 30)
                ->default('new');

            $table->string('status', 30)
                ->default('pending');

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->unique(
                ['institution_id', 'admission_no'],
                'admissions_institution_no_unique'
            );

            $table->index(['institution_id', 'status']);
            $table->index(['academic_year_id', 'status']);
            $table->index('admission_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
