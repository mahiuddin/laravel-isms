<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Institution extends Model
{
    protected $fillable = [
        'code',
        'name',
        'short_name',
        'email',
        'phone',
        'website',
        'address',
        'logo_path',
        'timezone',
        'currency',
        'default_locale',
        'supported_locales',
        'is_active',
    ];

    protected $casts = [
        'supported_locales' => 'array',
        'is_active' => 'boolean',
    ];

    public function campuses(): HasMany
    {
        return $this->hasMany(Campus::class);
    }

    public function educationProgrammes(): HasMany
    {
        return $this->hasMany(EducationProgramme::class);
    }

    public function attendanceSessions(): HasMany
    {
        return $this->hasMany(AttendanceSession::class);
    }

    public function settings(): HasMany
    {
        return $this->hasMany(InstitutionSetting::class);
    }
    
    public function students(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function guardians(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Guardian::class);
    }
    public function academicYears(): HasMany
    {
        return $this->hasMany(AcademicYear::class);
    }
    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }
    public function studentEnrolments(): HasMany
    {
        return $this->hasMany(StudentEnrolment::class);
    }

    public function programmeEnrolments(): HasMany
    {
        return $this->hasMany(ProgrammeEnrolment::class);
    }

    public function classLevels(): HasMany
    {
        return $this->hasMany(ClassLevel::class);
    }

    public function classSections(): HasMany
    {
        return $this->hasMany(ClassSection::class);
    }

    public function classEnrolments(): HasMany
    {
        return $this->hasMany(ClassEnrolment::class);
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    public function classLevelSubjects(): HasMany
    {
        return $this->hasMany(ClassLevelSubject::class);
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }

    public function teachingAssignments(): HasMany
    {
        return $this->hasMany(TeachingAssignment::class);
    }

    public function classTeacherAssignments(): HasMany
    {
        return $this->hasMany(ClassTeacherAssignment::class);
    }
}