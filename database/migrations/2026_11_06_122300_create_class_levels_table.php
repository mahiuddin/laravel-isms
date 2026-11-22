<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_levels', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('education_programme_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('name', 100);
            $table->string('code', 30);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['institution_id', 'education_programme_id', 'code'],
                'class_levels_institution_programme_code_unique'
            );

            $table->index(['education_programme_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_levels');
    }
};