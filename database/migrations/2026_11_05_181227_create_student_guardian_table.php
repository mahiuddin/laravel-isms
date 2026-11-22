<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_guardian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('guardian_id')
                ->constrained()
                ->cascadeOnDelete();

            // Father, Mother, Brother, Sister, Uncle, etc.
            $table->string('relationship', 50);

            $table->boolean('is_primary')->default(false);
            $table->boolean('is_emergency_contact')->default(false);
            $table->boolean('is_financially_responsible')->default(false);
            $table->boolean('can_pickup')->default(false);

            $table->timestamps();

            $table->unique(
                ['student_id', 'guardian_id'],
                'student_guardian_unique'
            );

            $table->index(['student_id', 'is_primary']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_guardian');
    }
};