<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class AttendanceRecord extends Model
{
    protected $fillable = [
        'institution_id',
        'attendance_sheet_id',
        'class_enrolment_id',
        'status',
        'arrival_time',
        'marked_by',
        'marked_at',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'marked_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (AttendanceRecord $record) {

            $sheet = AttendanceSheet::find($record->attendance_sheet_id);

            if (! $sheet) {
                throw ValidationException::withMessages([
                    'attendance_sheet_id' => 'Attendance sheet not found.',
                ]);
            }

            if ($sheet->status !== 'draft') {
                throw ValidationException::withMessages([
                    'attendance_sheet_id' => 'Attendance has already been submitted and cannot be modified.',
                ]);
            }

            $classEnrolment = ClassEnrolment::find(
                $record->class_enrolment_id
            );

            if (! $classEnrolment) {
                throw ValidationException::withMessages([
                    'class_enrolment_id' => 'Student enrolment not found.',
                ]);
            }

            if (
                $record->institution_id != $sheet->institution_id ||
                $record->institution_id != $classEnrolment->institution_id
            ) {
                throw ValidationException::withMessages([
                    'institution_id' => 'Attendance institution does not match the student enrolment.',
                ]);
            }

            if (
                $sheet->class_section_id != $classEnrolment->class_section_id
            ) {
                throw ValidationException::withMessages([
                    'class_enrolment_id' => 'This student does not belong to the selected class section.',
                ]);
            }

            if ($classEnrolment->status !== 'active') {
                throw ValidationException::withMessages([
                    'class_enrolment_id' => 'Only active student enrolments can have attendance records.',
                ]);
            }

            if (! in_array($record->status, [
                'present',
                'absent',
                'late',
                'leave',
            ], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Invalid attendance status.',
                ]);
            }

            if (! $record->marked_at) {
                $record->marked_at = now();
            }

            if (! $record->marked_by) {
                $record->marked_by = auth()->id();
            }
        });
    }

    // Relationships

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function attendanceSheet(): BelongsTo
    {
        return $this->belongsTo(AttendanceSheet::class);
    }

    public function classEnrolment(): BelongsTo
    {
        return $this->belongsTo(ClassEnrolment::class);
    }

    public function markedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'marked_by');
    }
}