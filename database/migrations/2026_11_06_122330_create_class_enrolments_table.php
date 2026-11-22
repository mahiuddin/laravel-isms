<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_enrolments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('programme_enrolment_id')
                ->constrained('programme_enrolments')
                ->restrictOnDelete();

            $table->foreignId('class_section_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('roll_number', 30);
            $table->date('assigned_date')->nullable();

            $table->string('status', 30)->default('active');

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->unique(
                'programme_enrolment_id',
                'class_enrolments_programme_enrolment_unique'
            );

            $table->unique(
                ['class_section_id', 'roll_number'],
                'class_enrolments_section_roll_unique'
            );

            $table->index(['class_section_id', 'status']);
            $table->index(['institution_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_enrolments');
    }
};