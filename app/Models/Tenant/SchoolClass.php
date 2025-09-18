<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Schema;

class SchoolClass extends Model
{
    protected $table = 'classes';
    
    protected $fillable = [
        'tenant_id',
        'name',
        'section',
        'full_name',
        'code',
        'description',
        'capacity',
        'class_teacher_id',
        'room',
        'start_time',
        'end_time',
        'schedule',
        'is_active',
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'schedule' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the students for the class.
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    /**
     * Get the subjects for the class.
     */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'class_subjects', 'class_id', 'subject_id');
    }

    /**
     * Scope a query to only include active classes.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to filter classes by tenant.
     */
    public function scopeByTenant($query, $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    /**
     * Scope a query to search classes by name or code.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%")
              ->orWhere('room', 'like', "%{$search}%");
        });
    }

    /**
     * Get the current student count for the class.
     */
    public function getCurrentStudentCountAttribute()
    {
        return $this->students()->count();
    }

    /**
     * Check if the class has available capacity.
     */
    public function hasAvailableCapacity()
    {
        return $this->current_student_count < $this->capacity;
    }

    /**
     * Get the available capacity.
     */
    public function getAvailableCapacityAttribute()
    {
        return $this->capacity - $this->current_student_count;
    }

    /**
     * Automatically generate full_name when name or section changes.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($class) {
            // Only set full_name if the column exists in the database
            if (Schema::hasColumn($class->getTable(), 'full_name')) {
                if ($class->section) {
                    $class->full_name = $class->name . ' - ' . $class->section;
                } else {
                    $class->full_name = $class->name;
                }
            }
        });
    }
}
