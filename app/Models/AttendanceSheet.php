<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class AttendanceSheet extends Model
{
    protected $fillable = [
        'institution_id',
        'campus_id',
        'academic_year_id',
        'class_section_id',
        'attendance_session_id',
        'attendance_date',
        'taken_by',
        'status',
        'submitted_at',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'submitted_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (AttendanceSheet $sheet) {

            $classSection = ClassSection::with('classLevel')
                ->find($sheet->class_section_id);

            if (! $classSection) {
                throw ValidationException::withMessages([
                    'class_section_id' => 'The selected class section does not exist.',
                ]);
            }

            if (
                $classSection->institution_id != $sheet->institution_id ||
                $classSection->campus_id != $sheet->campus_id ||
                $classSection->academic_year_id != $sheet->academic_year_id
            ) {
                throw ValidationException::withMessages([
                    'class_section_id' => 'The selected class section does not match the institution, campus or academic year.',
                ]);
            }

            $attendanceSession = AttendanceSession::find(
                $sheet->attendance_session_id
            );

            if (
                ! $attendanceSession ||
                $attendanceSession->institution_id != $sheet->institution_id
            ) {
                throw ValidationException::withMessages([
                    'attendance_session_id' => 'The selected attendance session is invalid.',
                ]);
            }

            if (! in_array($sheet->status, ['draft', 'submitted'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Invalid attendance sheet status.',
                ]);
            }

            $academicYear = AcademicYear::find($sheet->academic_year_id);

            if (! $academicYear) {
                throw ValidationException::withMessages([
                    'academic_year_id' => 'The selected academic year does not exist.',
                ]);
            }

            if (
                $sheet->attendance_date &&
                (
                    $sheet->attendance_date->lt($academicYear->start_date) ||
                    $sheet->attendance_date->gt($academicYear->end_date)
                )
            ) {
                throw ValidationException::withMessages([
                    'attendance_date' => 'Attendance date must be within the selected academic year.',
                ]);
            }

            // Prevent modification after submission.
            if (
                $sheet->exists &&
                $sheet->getOriginal('status') === 'submitted'
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Submitted attendance sheets cannot be modified.',
                ]);
            }
        });
    }

    // Relationships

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

    public function classSection(): BelongsTo
    {
        return $this->belongsTo(ClassSection::class);
    }

    public function attendanceSession(): BelongsTo
    {
        return $this->belongsTo(AttendanceSession::class);
    }

    public function takenBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'taken_by');
    }

    public function records(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}