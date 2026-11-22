<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Validation\ValidationException;

class ClassSection extends Model
{
    protected $fillable = [
        'institution_id',
        'campus_id',
        'academic_year_id',
        'class_level_id',
        'name',
        'code',
        'capacity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ClassSection $section) {
            $campus = Campus::find($section->campus_id);
            $academicYear = AcademicYear::find($section->academic_year_id);
            $classLevel = ClassLevel::find($section->class_level_id);

            if (
                ! $campus ||
                ! $academicYear ||
                ! $classLevel ||
                $campus->institution_id != $section->institution_id ||
                $academicYear->institution_id != $section->institution_id ||
                $classLevel->institution_id != $section->institution_id
            ) {
                throw ValidationException::withMessages([
                    'class_level_id' =>
                        'The campus, academic year and class level must belong to the selected institution.',
                ]);
            }

            if ($section->capacity !== null && $section->capacity < 1) {
                throw ValidationException::withMessages([
                    'capacity' => 'Class capacity must be at least 1.',
                ]);
            }
        });
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function classLevel(): BelongsTo
    {
        return $this->belongsTo(ClassLevel::class);
    }

    public function classEnrolments(): HasMany
    {
        return $this->hasMany(ClassEnrolment::class);
    }

    public function teachingAssignments(): HasMany
    {
        return $this->hasMany(TeachingAssignment::class);
    }

    public function classTeacherAssignment(): HasOne
    {
        return $this->hasOne(ClassTeacherAssignment::class);
    }

    public function teachingAssignmentHistories(): HasMany
    {
        return $this->hasMany(TeachingAssignmentHistory::class);
    }

    public function classTeacherAssignmentHistories(): HasMany
    {
        return $this->hasMany(ClassTeacherAssignmentHistory::class);
    }
}