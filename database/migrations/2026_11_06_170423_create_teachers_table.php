<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            // Optional connection to a system login account.
            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained()
                ->nullOnDelete();

            $table->string('teacher_code', 50);

            $table->string('name_en', 150);
            $table->string('name_bn', 150)->nullable();

            $table->string('gender', 20)->nullable();
            $table->date('date_of_birth')->nullable();

            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();

            $table->string('emergency_contact_name', 150)->nullable();
            $table->string('emergency_contact_phone', 30)->nullable();

            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();

            $table->string('designation', 100)->nullable();
            $table->string('qualification', 255)->nullable();

            $table->string('employment_type', 30)->default('permanent');
            $table->date('joining_date')->nullable();
            $table->date('leaving_date')->nullable();

            $table->string('photo_path')->nullable();

            $table->boolean('is_active')->default(true);

            $table->text('remarks')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['institution_id', 'teacher_code'],
                'teachers_institution_code_unique'
            );

            $table->index(['institution_id', 'is_active']);
            $table->index('name_en');
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};