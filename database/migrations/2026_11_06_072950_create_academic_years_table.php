<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('name', 100);
            $table->string('code', 30);

            $table->date('start_date');
            $table->date('end_date');

            $table->boolean('is_current')->default(false);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['institution_id', 'code'],
                'academic_years_institution_code_unique'
            );

            $table->index(['institution_id', 'is_current']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_years');
    }
};
