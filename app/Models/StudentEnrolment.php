<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class StudentEnrolment extends Model
{
    protected $fillable = [
        'institution_id',
        'student_id',
        'admission_id',
        'academic_year_id',
        'campus_id',
        'enrolment_no',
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
        static::creating(function (StudentEnrolment $enrolment) {
            if (blank($enrolment->enrolment_no)) {
                $year = $enrolment->enrolment_date
                    ? $enrolment->enrolment_date->format('Y')
                    : now()->format('Y');

                $enrolment->enrolment_no =
                    'ENR-' . $year . '-' . strtoupper(Str::random(6));
            }
        });

        static::saving(function (StudentEnrolment $enrolment) {
            $student = Student::find($enrolment->student_id);
            $admission = Admission::find($enrolment->admission_id);
            $academicYear = AcademicYear::find($enrolment->academic_year_id);
            $campus = Campus::find($enrolment->campus_id);

            if (
                ! $student ||
                ! $admission ||
                ! $academicYear ||
                ! $campus ||
                $student->institution_id != $enrolment->institution_id ||
                $admission->institution_id != $enrolment->institution_id ||
                $academicYear->institution_id != $enrolment->institution_id ||
                $campus->institution_id != $enrolment->institution_id ||
                $admission->student_id != $enrolment->student_id
            ) {
                throw ValidationException::withMessages([
                    'student_id' => 'The student, admission, academic year and campus must belong to the selected institution, and the admission must belong to the selected student.',
                ]);
            }

            if ($admission->status !== 'approved') {
                throw ValidationException::withMessages([
                    'admission_id' => 'Only students with approved admissions can be enrolled.',
                ]);
            }
        });
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class);
    }

    public function programmeEnrolments(): HasMany
    {
        return $this->hasMany(ProgrammeEnrolment::class);
    }
}
