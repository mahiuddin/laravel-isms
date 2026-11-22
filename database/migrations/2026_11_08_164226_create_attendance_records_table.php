<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('attendance_sheet_id')
                ->constrained('attendance_sheets')
                ->cascadeOnDelete();

            $table->foreignId('class_enrolment_id')
                ->constrained('class_enrolments')
                ->restrictOnDelete();

            $table->string('status', 20);
            // present, absent, late, leave

            $table->time('arrival_time')->nullable();

            $table->foreignId('marked_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('marked_at')->nullable();

            $table->text('remarks')->nullable();

            $table->timestamps();

            // A student can have only one attendance record per sheet.
            $table->unique(
                ['attendance_sheet_id', 'class_enrolment_id'],
                'attendance_record_unique'
            );

            $table->index(
                ['institution_id', 'status'],
                'att_record_institution_status_idx'
            );

            $table->index(
                ['class_enrolment_id', 'status'],
                'att_record_enrolment_status_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
