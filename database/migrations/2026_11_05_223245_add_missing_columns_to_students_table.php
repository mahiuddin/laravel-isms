<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('institution_id')
                ->after('id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('student_code', 50)->unique();

            $table->string('name_en', 150)->nullable();
            $table->string('name_bn', 150)->nullable();

            $table->date('date_of_birth')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('blood_group', 5)->nullable();

            $table->string('birth_registration_no', 50)->nullable();
            $table->string('nationality', 100)->nullable();

            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();

            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();

            $table->string('photo_path')->nullable();

            $table->boolean('is_active')->default(true);

            $table->softDeletes();

            $table->index('name_en');
            $table->index('name_bn');
            $table->index('date_of_birth');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['institution_id']);

            $table->dropUnique(['student_code']);

            $table->dropIndex(['name_en']);
            $table->dropIndex(['name_bn']);
            $table->dropIndex(['date_of_birth']);

            $table->dropColumn([
                'institution_id',
                'student_code',
                'name_en',
                'name_bn',
                'date_of_birth',
                'gender',
                'blood_group',
                'birth_registration_no',
                'nationality',
                'phone',
                'email',
                'present_address',
                'permanent_address',
                'photo_path',
                'is_active',
                'deleted_at',
            ]);
        });
    }
};
