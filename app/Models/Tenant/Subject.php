<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Subject extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'credits',
        'type',
        'difficulty_level',
        'prerequisites',
        'department',
        'instructor',
        'objectives',
        'outline',
        'assessment_method',
        'grading_scale',
        'passing_grade',
        'max_attempts',
        'is_active',
        'academic_year',
        'semester',
        'class_level',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'credits' => 'integer',
        'passing_grade' => 'integer',
        'max_attempts' => 'integer',
    ];


    /**
     * Get the classes that use this subject
     */
    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'class_subjects', 'subject_id', 'class_id');
    }

    /**
     * Scope to get only active subjects
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

}
