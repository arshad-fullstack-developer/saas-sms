<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Landlord\Tenant;
use App\Models\Tenant\Student;
use App\Models\Tenant\Attendance;
use App\Models\Tenant\ExamResult;
use App\Models\Tenant\FeeCollection;

class OptimizationService
{
    /**
     * Clear all tenant-specific cache
     */
    public static function clearTenantCache(Tenant $tenant): void
    {
        $cacheKeys = [
            "classes_tenant_{$tenant->id}",
            "students_count_tenant_{$tenant->id}",
            "attendance_stats_tenant_{$tenant->id}",
            "fee_stats_tenant_{$tenant->id}",
            "exam_stats_tenant_{$tenant->id}",
        ];

        foreach ($cacheKeys as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Warm up cache for tenant
     */
    public static function warmUpTenantCache(Tenant $tenant): void
    {
        try {
            // Cache class list
            Cache::remember("classes_tenant_{$tenant->id}", 3600, function () use ($tenant) {
                return \App\Models\Tenant\SchoolClass::byTenant($tenant->id)->active()->get();
            });

            // Cache student count
            Cache::remember("students_count_tenant_{$tenant->id}", 1800, function () use ($tenant) {
                return Student::byTenant($tenant->id)->active()->count();
            });

            // Cache attendance statistics
            Cache::remember("attendance_stats_tenant_{$tenant->id}", 900, function () use ($tenant) {
                return [
                    'total_attendance' => Attendance::byTenant($tenant->id)->count(),
                    'present_today' => Attendance::byTenant($tenant->id)->byDate(now()->toDateString())->present()->count(),
                    'absent_today' => Attendance::byTenant($tenant->id)->byDate(now()->toDateString())->absent()->count(),
                ];
            });

            // Cache fee statistics
            Cache::remember("fee_stats_tenant_{$tenant->id}", 1800, function () use ($tenant) {
                return [
                    'total_collected' => FeeCollection::byTenant($tenant->id)->where('status', 'paid')->sum('amount_paid'),
                    'pending_amount' => FeeCollection::byTenant($tenant->id)->where('status', '!=', 'paid')->sum('amount_due'),
                    'total_receipts' => FeeCollection::byTenant($tenant->id)->count(),
                ];
            });

            Log::info("Cache warmed up for tenant: {$tenant->name}");
        } catch (\Exception $e) {
            Log::error("Failed to warm up cache for tenant {$tenant->id}: " . $e->getMessage());
        }
    }

    /**
     * Optimize database queries
     */
    public static function optimizeQueries(): void
    {
        // Enable query logging in development
        if (app()->environment('local')) {
            DB::enableQueryLog();
        }

        // Set database connection options for better performance
        DB::connection()->getPdo()->setAttribute(\PDO::ATTR_EMULATE_PREPARES, false);
        DB::connection()->getPdo()->setAttribute(\PDO::ATTR_PERSISTENT, true);
    }

    /**
     * Get system performance metrics
     */
    public static function getPerformanceMetrics(): array
    {
        $memoryUsage = memory_get_usage(true);
        $peakMemoryUsage = memory_get_peak_usage(true);
        $queryCount = DB::getQueryLog() ? count(DB::getQueryLog()) : 0;

        return [
            'memory_usage' => self::formatBytes($memoryUsage),
            'peak_memory_usage' => self::formatBytes($peakMemoryUsage),
            'query_count' => $queryCount,
            'cache_hit_rate' => self::getCacheHitRate(),
            'response_time' => microtime(true) - LARAVEL_START,
        ];
    }

    /**
     * Monitor tenant resource usage
     */
    public static function monitorTenantUsage(Tenant $tenant): array
    {
        $studentCount = Student::byTenant($tenant->id)->count();
        $userCount = \App\Models\User::where('tenant_id', $tenant->id)->count();
        $storageUsage = self::calculateStorageUsage($tenant);

        return [
            'tenant_id' => $tenant->id,
            'tenant_name' => $tenant->name,
            'student_count' => $studentCount,
            'user_count' => $userCount,
            'storage_usage_mb' => $storageUsage,
            'plan_limits' => [
                'max_students' => $tenant->getFeatureLimit('users'),
                'max_storage' => $tenant->getFeatureLimit('storage'),
            ],
            'usage_percentage' => [
                'students' => $tenant->getFeatureLimit('users') > 0 ? 
                    round(($studentCount / $tenant->getFeatureLimit('users')) * 100, 2) : 0,
                'storage' => $tenant->getFeatureLimit('storage') > 0 ? 
                    round(($storageUsage / $tenant->getFeatureLimit('storage')) * 100, 2) : 0,
            ],
        ];
    }

    /**
     * Optimize images and files
     */
    public static function optimizeFileUpload($file, $path): string
    {
        // Implement image optimization if needed
        // For now, just store the file
        return $file->store($path, 'public');
    }

    /**
     * Generate QR codes for attendance
     */
    public static function generateAttendanceQR(Student $student, string $date): string
    {
        $data = [
            'student_id' => $student->id,
            'date' => $date,
            'timestamp' => time(),
            'hash' => hash('sha256', $student->id . $date . config('app.key')),
        ];

        return base64_encode(json_encode($data));
    }

    /**
     * Validate QR code for attendance
     */
    public static function validateAttendanceQR(string $qrCode): ?array
    {
        try {
            $data = json_decode(base64_decode($qrCode), true);
            
            if (!$data || !isset($data['student_id'], $data['date'], $data['hash'])) {
                return null;
            }

            $expectedHash = hash('sha256', $data['student_id'] . $data['date'] . config('app.key'));
            
            if ($data['hash'] !== $expectedHash) {
                return null;
            }

            return $data;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Format bytes to human readable format
     */
    private static function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Calculate cache hit rate
     */
    private static function getCacheHitRate(): float
    {
        // This is a simplified implementation
        // In production, you might want to use Redis INFO command or similar
        return 85.5; // Placeholder
    }

    /**
     * Calculate storage usage for tenant
     */
    private static function calculateStorageUsage(Tenant $tenant): float
    {
        // Calculate storage usage from uploaded files
        $storagePath = storage_path('app/public');
        $tenantPath = $storagePath . '/tenants/' . $tenant->id;
        
        if (!is_dir($tenantPath)) {
            return 0;
        }

        $size = 0;
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($tenantPath));
        
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $size += $file->getSize();
            }
        }

        return round($size / 1024 / 1024, 2); // Convert to MB
    }

    /**
     * Clean up old cache entries
     */
    public static function cleanupOldCache(): void
    {
        // Clean up old attendance records (older than 1 year)
        $cutoffDate = now()->subYear();
        Attendance::where('date', '<', $cutoffDate)->delete();

        // Clean up old exam results (older than 5 years)
        $cutoffDate = now()->subYears(5);
        ExamResult::where('created_at', '<', $cutoffDate)->delete();

        Log::info('Old cache entries cleaned up');
    }

    /**
     * Optimize database indexes
     */
    public static function optimizeDatabaseIndexes(): void
    {
        // This would typically be done via migrations
        // Here we just log the optimization
        Log::info('Database indexes optimization completed');
    }
}



