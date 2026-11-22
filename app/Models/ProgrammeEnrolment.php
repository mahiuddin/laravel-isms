<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class ProgrammeEnrolment extends Model
{
    protected $fillable = [
        'institution_id',
        'student_enrolment_id',
        'education_programme_id',
        'programme_enrolment_no',
        'enrolment_date',
        'status',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'enrolment_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ProgrammeEnrolment $enrolment) {
            if (blank($enrolment->programme_enrolment_no)) {
                $year = $enrolment->enrolment_date
                    ? $enrolment->enrolment_date->format('Y')
                    : now()->format('Y');

                $enrolment->programme_enrolment_no =
                    'PEN-' . $year . '-' . strtoupper(Str::random(6));
            }
        });

        static::saving(function (ProgrammeEnrolment $enrolment) {
            $studentEnrolment = StudentEnrolment::find(
                $enrolment->student_enrolment_id
            );

            $programme = EducationProgramme::find(
                $enrolment->education_programme_id
            );

            if (
                ! $studentEnrolment ||
                ! $programme ||
                $studentEnrolment->institution_id != $enrolment->institution_id ||
                $programme->institution_id != $enrolment->institution_id
            ) {
                throw ValidationException::withMessages([
                    'education_programme_id' =>
                        'The student enrolment and education programme must belong to the selected institution.',
                ]);
            }

            if ($studentEnrolment->status !== 'active') {
                throw ValidationException::withMessages([
                    'student_enrolment_id' =>
                        'Only active student enrolments can receive programme enrolments.',
                ]);
            }
        });
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function studentEnrolment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrolment::class);
    }

    public function educationProgramme(): BelongsTo
    {
        return $this->belongsTo(EducationProgramme::class);
    }

    public function classEnrolment(): HasOne
    {
        return $this->hasOne(ClassEnrolment::class);
    }
}
