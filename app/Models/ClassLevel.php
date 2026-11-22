<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class ClassLevel extends Model
{
    protected $fillable = [
        'institution_id',
        'education_programme_id',
        'name',
        'code',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ClassLevel $classLevel) {
            $programme = EducationProgramme::find(
                $classLevel->education_programme_id
            );

            if (
                ! $programme ||
                $programme->institution_id != $classLevel->institution_id
            ) {
                throw ValidationException::withMessages([
                    'education_programme_id' =>
                        'The education programme must belong to the selected institution.',
                ]);
            }
        });
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function educationProgramme(): BelongsTo
    {
        return $this->belongsTo(EducationProgramme::class);
    }

    public function classSections(): HasMany
    {
        return $this->hasMany(ClassSection::class);
    }

    public function classLevelSubjects(): HasMany
    {
        return $this->hasMany(ClassLevelSubject::class);
    }
}