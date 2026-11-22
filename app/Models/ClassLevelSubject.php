<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class ClassLevelSubject extends Model
{
    protected $fillable = [
        'institution_id',
        'class_level_id',
        'subject_id',
        'is_compulsory',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_compulsory' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ClassLevelSubject $assignment) {
            $classLevel = ClassLevel::find($assignment->class_level_id);
            $subject = Subject::find($assignment->subject_id);

            if (
                ! $classLevel ||
                ! $subject ||
                $classLevel->institution_id != $assignment->institution_id ||
                $subject->institution_id != $assignment->institution_id ||
                $classLevel->education_programme_id != $subject->education_programme_id
            ) {
                throw ValidationException::withMessages([
                    'subject_id' => 'The selected subject and class level must belong to the same institution and education programme.',
                ]);
            }
        });
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function classLevel(): BelongsTo
    {
        return $this->belongsTo(ClassLevel::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}