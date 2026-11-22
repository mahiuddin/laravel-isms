<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class ClassTeacherAssignment extends Model
{
    protected $fillable = [
        'institution_id',
        'teacher_id',
        'class_section_id',
        'assigned_date',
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
        static::saving(function (ClassTeacherAssignment $assignment) {
            $teacher = Teacher::find($assignment->teacher_id);
            $classSection = ClassSection::find($assignment->class_section_id);

            if (
                ! $teacher ||
                ! $classSection ||
                $teacher->institution_id != $assignment->institution_id ||
                $classSection->institution_id != $assignment->institution_id
            ) {
                throw ValidationException::withMessages([
                    'teacher_id' => 'The teacher and class section must belong to the selected institution.',
                ]);
            }

            if (! $teacher->is_active) {
                throw ValidationException::withMessages([
                    'teacher_id' => 'Inactive teachers cannot be assigned as class teachers.',
                ]);
            }

            if (! $classSection->is_active) {
                throw ValidationException::withMessages([
                    'class_section_id' => 'Inactive class sections cannot receive class teacher assignments.',
                ]);
            }
        });

        static::updating(function (ClassTeacherAssignment $assignment) {
            if (! $assignment->isDirty(['teacher_id', 'assigned_date'])) {
                return;
            }

            ClassTeacherAssignmentHistory::create([
                'class_teacher_assignment_id' => $assignment->id,
                'institution_id' => $assignment->getRawOriginal('institution_id'),
                'teacher_id' => $assignment->getRawOriginal('teacher_id'),
                'class_section_id' => $assignment->getRawOriginal('class_section_id'),
                'assigned_date' => $assignment->getRawOriginal('assigned_date'),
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

    public function histories(): HasMany
    {
        return $this->hasMany(ClassTeacherAssignmentHistory::class);
    }
}
