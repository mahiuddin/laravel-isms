<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Guardian extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'institution_id',
        'name_en',
        'name_bn',
        'phone',
        'alternate_phone',
        'email',
        'occupation',
        'address',
    ];

    protected function casts(): array
    {
        return [];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(
            Student::class,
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
}