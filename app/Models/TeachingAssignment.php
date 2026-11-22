<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class TeachingAssignment extends Model
{
    protected $fillable = [
        'institution_id',
        'teacher_id',
        'class_section_id',
        'subject_id',
        'assigned_date',
        'end_date',
        'is_active',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'assigned_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (TeachingAssignment $assignment) {
            $teacher = Teacher::find($assignment->teacher_id);

            $classSection = ClassSection::with('classLevel')
                ->find($assignment->class_section_id);

            $subject = Subject::find($assignment->subject_id);

            // Confirm the selected subject is configured for this class level.
            $subjectIsAssignedToClass = $classSection->classLevel
                ->classLevelSubjects()
                ->where('subject_id', $subject->id)
                ->where('is_active', true)
                ->exists();

            if (! $subjectIsAssignedToClass) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'subject_id' => 'This subject is not assigned to the selected class level.',
                ]);
            }

            if (
                ! $teacher ||
                ! $classSection ||
                ! $subject ||
                $teacher->institution_id != $assignment->institution_id ||
                $classSection->institution_id != $assignment->institution_id ||
                $subject->institution_id != $assignment->institution_id
            ) {
                throw ValidationException::withMessages([
                    'teacher_id' => 'The teacher, class section and subject must belong to the selected institution.',
                ]);
            }

            if (
                ! $classSection->classLevel ||
                $classSection->classLevel->education_programme_id
                    != $subject->education_programme_id
            ) {
                throw ValidationException::withMessages([
                    'subject_id' => 'The selected subject must belong to the class section education programme.',
                ]);
            }

            if (! $teacher->is_active) {
                throw ValidationException::withMessages([
                    'teacher_id' => 'Inactive teachers cannot receive new teaching assignments.',
                ]);
            }

            if (! $classSection->is_active) {
                throw ValidationException::withMessages([
                    'class_section_id' => 'Inactive class sections cannot receive teaching assignments.',
                ]);
            }

            if (! $subject->is_active) {
                throw ValidationException::withMessages([
                    'subject_id' => 'Inactive subjects cannot receive teaching assignments.',
                ]);
            }

            if (
                $assignment->assigned_date &&
                $assignment->end_date &&
                $assignment->end_date->lt($assignment->assigned_date)
            ) {
                throw ValidationException::withMessages([
                    'end_date' => 'The end date cannot be earlier than the assigned date.',
                ]);
            }
        });

        static::updating(function (TeachingAssignment $assignment) {
            if (! $assignment->isDirty([
                'teacher_id',
                'class_section_id',
                'subject_id',
                'assigned_date',
                'end_date',
                'is_active',
            ])) {
                return;
            }

            TeachingAssignmentHistory::create([
                'teaching_assignment_id' => $assignment->id,
                'institution_id' => $assignment->getRawOriginal('institution_id'),
                'teacher_id' => $assignment->getRawOriginal('teacher_id'),
                'class_section_id' => $assignment->getRawOriginal('class_section_id'),
                'subject_id' => $assignment->getRawOriginal('subject_id'),
                'assigned_date' => $assignment->getRawOriginal('assigned_date'),
                'end_date' => $assignment->getRawOriginal('end_date'),
                'is_active' => $assignment->getRawOriginal('is_active'),
                'changed_by' => auth()->id(),
                'changed_at' => now(),
            ]);
        });
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function classSection(): BelongsTo
    {
        return $this->belongsTo(ClassSection::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(TeachingAssignmentHistory::class);
    }
}
