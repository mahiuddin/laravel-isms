<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_sheets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('campus_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('academic_year_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('class_section_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('attendance_session_id')
                ->constrained('attendance_sessions')
                ->restrictOnDelete();

            $table->date('attendance_date');

            $table->foreignId('taken_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('status', 20)->default('draft');
            // draft, submitted

            $table->timestamp('submitted_at')->nullable();

            $table->text('remarks')->nullable();

            $table->timestamps();

            // One sheet per section, session and date.
            $table->unique(
                ['class_section_id', 'attendance_session_id', 'attendance_date'],
                'attendance_sheet_unique'
            );

            $table->index(
                ['institution_id', 'attendance_date'],
                'att_sheet_institution_date_idx'
            );

            $table->index(
                ['academic_year_id', 'attendance_date'],
                'att_sheet_year_date_idx'
            );

            $table->index('status', 'att_sheet_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_sheets');
    }
};