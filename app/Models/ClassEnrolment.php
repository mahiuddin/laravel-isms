<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class ClassEnrolment extends Model
{
    protected $fillable = [
        'institution_id',
        'programme_enrolment_id',
        'class_section_id',
        'roll_number',
        'assigned_date',
        'status',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'assigned_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ClassEnrolment $classEnrolment) {
            $programmeEnrolment = ProgrammeEnrolment::with([
                'studentEnrolment',
            ])->find($classEnrolment->programme_enrolment_id);

            $section = ClassSection::with([
                'classLevel',
            ])->find($classEnrolment->class_section_id);

            if (! $programmeEnrolment || ! $section) {
                throw ValidationException::withMessages([
                    'class_section_id' =>
                        'The selected programme enrolment or class section does not exist.',
                ]);
            }

            $studentEnrolment = $programmeEnrolment->studentEnrolment;

            $isValid =
                $studentEnrolment &&
                $programmeEnrolment->institution_id == $classEnrolment->institution_id &&
                $section->institution_id == $classEnrolment->institution_id &&
                $studentEnrolment->institution_id == $classEnrolment->institution_id &&
                $section->academic_year_id == $studentEnrolment->academic_year_id &&
                $section->campus_id == $studentEnrolment->campus_id &&
                $section->classLevel->education_programme_id == $programmeEnrolment->education_programme_id;

            if (! $isValid) {
                throw ValidationException::withMessages([
                    'class_section_id' =>
                        'The class section must match the student enrolment institution, campus, academic year and education programme.',
                ]);
            }

            if (
                $programmeEnrolment->status !== 'active' ||
                $studentEnrolment->status !== 'active'
            ) {
                throw ValidationException::withMessages([
                    'programme_enrolment_id' =>
                        'Only students with active student and programme enrolments can be assigned to a class.',
                ]);
            }
        });
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function programmeEnrolment(): BelongsTo
    {
        return $this->belongsTo(ProgrammeEnrolment::class);
    }

    public function classSection(): BelongsTo
    {
        return $this->belongsTo(ClassSection::class);
    }
}