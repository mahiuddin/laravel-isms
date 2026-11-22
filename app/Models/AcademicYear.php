<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class AcademicYear extends Model
{
    protected $fillable = [
        'institution_id',
        'name',
        'code',
        'start_date',
        'end_date',
        'is_current',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
    
protected static function booted(): void
{
    static::saving(function (AcademicYear $academicYear) {
        if (
            $academicYear->start_date &&
            $academicYear->end_date &&
            $academicYear->start_date->gt($academicYear->end_date)
        ) {
            throw ValidationException::withMessages([
                'end_date' => 'The end date must be after or equal to the start date.',
            ]);
        }

        $duplicateCode = static::query()
            ->where('institution_id', $academicYear->institution_id)
            ->where('code', $academicYear->code)
            ->when(
                $academicYear->exists,
                fn ($query) => $query->where(
                    'id',
                    '!=',
                    $academicYear->getKey()
                )
            )
            ->exists();

        if ($duplicateCode) {
            throw ValidationException::withMessages([
                'code' => 'This academic year code already exists for this institution.',
            ]);
        }

        if ($academicYear->start_date && $academicYear->end_date) {
            $overlappingYear = static::query()
                ->where('institution_id', $academicYear->institution_id)
                ->whereDate('start_date', '<=', $academicYear->end_date)
                ->whereDate('end_date', '>=', $academicYear->start_date)
                ->when(
                    $academicYear->exists,
                    fn ($query) => $query->where(
                        'id',
                        '!=',
                        $academicYear->getKey()
                    )
                )
                ->exists();

            if ($overlappingYear) {
                throw ValidationException::withMessages([
                    'start_date' => 'This date range overlaps another academic year.',
                ]);
            }
        }
    });

    static::saved(function (AcademicYear $academicYear) {
        if ($academicYear->is_current) {
            static::query()
                ->where('institution_id', $academicYear->institution_id)
                ->where('id', '!=', $academicYear->getKey())
                ->where('is_current', true)
                ->update(['is_current' => false]);
        }
    });
}


    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }

    public function studentEnrolments(): HasMany
    {
        return $this->hasMany(StudentEnrolment::class);
    }

    public function classSections(): HasMany
    {
        return $this->hasMany(ClassSection::class);
    }
}
