<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'blood_group',
        'religion',
        'nationality',
        'photo',
        'admission_type',
        'admission_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'admission_date' => 'date',
    ];

    protected $appends = [
        'full_name',
        'age',
        'current_class_name',
    ];

    // Relationships
    public function guardians(): HasMany
    {
        return $this->hasMany(Guardian::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function examResults(): HasMany
    {
        return $this->hasMany(ExamResult::class);
    }

    public function feeCollections(): HasMany
    {
        return $this->hasMany(FeeCollection::class);
    }

    public function currentClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    // Scopes for optimization
    public function scopeActive(Builder $query): void
    {
        $query->where('status', 'active');
    }

    public function scopeByTenant(Builder $query, int $tenantId): void
    {
        $query->where('tenant_id', $tenantId);
    }

    public function scopeByClass(Builder $query, int $classId): void
    {
        $query->where('class_id', $classId);
    }

    public function scopeByStatus(Builder $query, string $status): void
    {
        $query->where('status', $status);
    }

    public function scopeSearch(Builder $query, string $search): void
    {
        $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('student_id', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    // Accessors
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }

    public function getCurrentClassNameAttribute(): ?string
    {
        return $this->currentClass?->full_name;
    }

    // Methods
    public static function generateStudentId(): string
    {
        $year = date('Y');
        $count = static::whereYear('created_at', $year)
                      ->count() + 1;
        
        return "STU-{$year}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function getAttendancePercentage(string $month = null): float
    {
        $query = $this->attendances();
        
        if ($month) {
            $query->whereYear('date', date('Y', strtotime($month)))
                  ->whereMonth('date', date('m', strtotime($month)));
        }

        $total = $query->count();
        $present = $query->where('status', 'present')->count();

        return $total > 0 ? round(($present / $total) * 100, 2) : 0;
    }

    public function getOverallPercentage(): float
    {
        $results = $this->examResults()->with('exam')->get();
        
        if ($results->isEmpty()) {
            return 0;
        }

        $totalMarks = $results->sum('total_marks');
        $obtainedMarks = $results->sum('marks_obtained');

        return $totalMarks > 0 ? round(($obtainedMarks / $totalMarks) * 100, 2) : 0;
    }

    public function getPendingFees(): float
    {
        return $this->feeCollections()
                   ->where('status', '!=', 'paid')
                   ->sum('amount_due');
    }

    // Boot method for auto-generating student ID
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($student) {
            // Always generate a new student_id, ignore any value from form
            $student->student_id = static::generateStudentId();
        });
    }
}
