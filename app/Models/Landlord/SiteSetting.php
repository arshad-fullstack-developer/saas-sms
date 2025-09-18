<?php

namespace App\Models\Landlord;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'site_title',
        'primary_color',
        'secondary_color',
        'accent_color',
        'text_color',
        'background_color',
        'dark_mode',
    ];

    protected $casts = [
        'dark_mode' => 'boolean',
    ];

    /**
     * Get the tenant that owns the setting.
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get CSS variables for the theme.
     */
    public function getCssVariables()
    {
        return [
            '--primary-color' => $this->primary_color,
            '--secondary-color' => $this->secondary_color,
            '--accent-color' => $this->accent_color,
            '--text-color' => $this->text_color,
            '--background-color' => $this->background_color,
        ];
    }

    /**
     * Get the primary color with opacity.
     */
    public function getPrimaryColorWithOpacity($opacity = 1)
    {
        $hex = ltrim($this->primary_color, '#');
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        
        return "rgba($r, $g, $b, $opacity)";
    }
}
