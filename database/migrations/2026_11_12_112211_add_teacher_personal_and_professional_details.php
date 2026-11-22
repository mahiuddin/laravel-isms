<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('father_name', 150)->nullable();
            $table->string('mother_name', 150)->nullable();
            $table->string('blood_group', 5)->nullable();
            $table->text('experience')->nullable();

            $table->text('qualification')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn([
                'father_name',
                'mother_name',
                'blood_group',
                'experience',
            ]);

            $table->string('qualification', 255)->nullable()->change();
        });
    }
};
