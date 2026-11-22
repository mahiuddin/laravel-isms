<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_sections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('campus_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->restrictOnDelete();

            $table->foreignId('class_level_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('name', 100);
            $table->string('code', 30);
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['campus_id', 'academic_year_id', 'class_level_id', 'code'],
                'class_sections_campus_year_level_code_unique'
            );

            $table->index(['academic_year_id', 'is_active']);
            $table->index(['class_level_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_sections');
    }
};