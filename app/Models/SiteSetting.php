<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'site_tagline',
        'site_logo',
        'site_favicon',
        'phone',
        'email',
        'address',
        'business_hours',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'instagram_url',
        'google_analytics_id',
        'header_scripts',
        'footer_scripts',
        'footer_text',
        'emergency_banner_enabled',
        'emergency_banner_text',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'business_hours' => 'array',
        'emergency_banner_enabled' => 'boolean',
    ];

    /**
     * Get the singleton instance
     */
    public static function current()
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Patriot Pest Control',
                'site_tagline' => 'Protecting Your Home, One Pest at a Time',
                'phone' => '(555) 123-4567',
                'email' => 'info@patriotpestcontrol.com',
                'address' => '123 Main St, Your City, ST 12345',
            ]
        );
    }
}
