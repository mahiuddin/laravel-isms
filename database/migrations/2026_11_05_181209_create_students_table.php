<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            // Permanent student identity
            $table->string('student_code', 50);

            // Personal information
            $table->string('name_en', 150)->nullable();
            $table->string('name_bn', 150)->nullable();

            $table->date('date_of_birth')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('blood_group', 5)->nullable();
            $table->string('birth_registration_no', 50)->nullable();
            $table->string('nationality', 100)->nullable();

            // Contact information
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();

            // Address information
            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();

            // Student photograph
            $table->string('photo_path')->nullable();

            // Record status
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            // Student code is unique within an institution
            $table->unique(
                ['institution_id', 'student_code'],
                'students_institution_code_unique'
            );

            $table->index('name_en');
            $table->index('name_bn');
            $table->index('date_of_birth');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};