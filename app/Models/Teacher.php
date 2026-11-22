<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Teacher extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'institution_id',
        'user_id',
        'teacher_code',
        'name_en',
        'name_bn',
        'father_name',
        'mother_name',
        'blood_group',
        'experience',
        'gender',
        'date_of_birth',
        'phone',
        'email',
        'emergency_contact_name',
        'emergency_contact_phone',
        'present_address',
        'permanent_address',
        'designation',
        'qualification',
        'employment_type',
        'joining_date',
        'leaving_date',
        'photo_path',
        'cv_path',
        'is_active',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'joining_date' => 'date',
            'leaving_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function teachingAssignments(): HasMany
    {
        return $this->hasMany(TeachingAssignment::class);
    }

    public function classTeacherAssignments(): HasMany
    {
        return $this->hasMany(ClassTeacherAssignment::class);
    }

    public function teachingAssignmentHistories(): HasMany
    {
        return $this->hasMany(TeachingAssignmentHistory::class);
    }

    public function classTeacherAssignmentHistories(): HasMany
    {
        return $this->hasMany(ClassTeacherAssignmentHistory::class);
    }
}
