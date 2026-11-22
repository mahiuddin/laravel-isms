<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Student;
use App\Models\User;


class Admission extends Model
{
    protected $fillable = [
        'institution_id',
        'campus_id',
        'student_id',
        'academic_year_id',
        'admission_no',
        'application_date',
        'admission_date',
        'admission_type',
        'status',
        'approved_by',
        'approved_at',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'application_date' => 'date',
            'admission_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    
protected static function booted(): void
{
    static::creating(function (Admission $admission) {
        if (blank($admission->admission_no)) {
            $year = $admission->admission_date
                ? date('Y', strtotime($admission->admission_date))
                : now()->format('Y');

            $admission->admission_no =
                'ADM-' . $year . '-' . strtoupper(Str::random(6));
        }
    });

    static::saving(function (Admission $admission) {
        $student = Student::find($admission->student_id);
        $campus = Campus::find($admission->campus_id);
        $academicYear = AcademicYear::find($admission->academic_year_id);

        if (
            ! $student ||
            ! $campus ||
            ! $academicYear ||
            $student->institution_id != $admission->institution_id ||
            $campus->institution_id != $admission->institution_id ||
            $academicYear->institution_id != $admission->institution_id
        ) {
            throw ValidationException::withMessages([
                'institution_id' => 'The student, campus and academic year must belong to the selected institution.',
            ]);
        }

        if (
            $admission->admission_date &&
            $admission->application_date &&
            $admission->admission_date->lt($admission->application_date)
        ) {
            throw ValidationException::withMessages([
                'admission_date' => 'Admission date cannot be earlier than the application date.',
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

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function studentEnrolments(): HasMany
    {
        return $this->hasMany(StudentEnrolment::class);
    }
}
