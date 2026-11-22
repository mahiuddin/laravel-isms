<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'institution_id',
        'student_code',
        'name_en',
        'name_bn',
        'date_of_birth',
        'gender',
        'blood_group',
        'birth_registration_no',
        'nationality',
        'phone',
        'email',
        'present_address',
        'permanent_address',
        'photo_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(
            Guardian::class,
            'student_guardian'
        )
            ->withPivot([
                'id',
                'relationship',
                'is_primary',
                'is_emergency_contact',
                'is_financially_responsible',
                'can_pickup',
            ])
            ->withTimestamps();
    }

    public function admission(): HasOne
    {
        return $this->hasOne(Admission::class);
    }

    public function studentEnrolments(): HasMany
    {
        return $this->hasMany(StudentEnrolment::class);
    }
}