<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassTeacherAssignmentHistory extends Model
{
    protected $fillable = [
        'class_teacher_assignment_id',
        'institution_id',
        'teacher_id',
        'class_section_id',
        'assigned_date',
        'changed_by',
        'changed_at',
    ];

    protected function casts(): array
    {
        return [
            'assigned_date' => 'date',
            'changed_at' => 'datetime',
        ];
    }

    public function classTeacherAssignment(): BelongsTo
    {
        return $this->belongsTo(ClassTeacherAssignment::class);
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

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}