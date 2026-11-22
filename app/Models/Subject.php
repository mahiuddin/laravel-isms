<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = [
        'institution_id',
        'education_programme_id',
        'name',
        'name_bn',
        'code',
        'description',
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

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function educationProgramme(): BelongsTo
    {
        return $this->belongsTo(EducationProgramme::class);
    }

    public function classLevelSubjects(): HasMany
    {
        return $this->hasMany(ClassLevelSubject::class);
    }

    public function teachingAssignments(): HasMany
    {
        return $this->hasMany(TeachingAssignment::class);
    }

    public function teachingAssignmentHistories(): HasMany
    {
        return $this->hasMany(TeachingAssignmentHistory::class);
    }
}