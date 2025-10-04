<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\SiteSetting;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Json;

/**
 * @extends ModelResource<SiteSetting>
 */
class SiteSettingResource extends ModelResource
{
    protected string $model = SiteSetting::class;

    protected string $title = 'Site Settings';

    protected array $with = [];

    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Site Name', 'site_name')->sortable(),
            Text::make('Phone', 'phone'),
            Text::make('Email', 'email'),
        ];
    }

    protected function formFields(): iterable
    {
        return [
            ID::make()->sortable(),
            
            // Basic Information
            Text::make('Site Name', 'site_name')
                ->required()
                ->sortable(),
            Text::make('Phone', 'phone'),
            Text::make('Email', 'email'),
            Text::make('Site Tagline', 'site_tagline')
                ->hideOnIndex(),
            
            // Branding
            Image::make('Site Logo', 'site_logo')
                ->disk('public')
                ->dir('settings')
                ->allowedExtensions(['jpg', 'jpeg', 'png', 'svg', 'webp'])
                ->hideOnIndex(),
            Image::make('Favicon', 'site_favicon')
                ->disk('public')
                ->dir('settings')
                ->allowedExtensions(['ico', 'png'])
                ->hideOnIndex(),
            
            // Contact Information (already shown above)
            Textarea::make('Address', 'address')
                ->hideOnIndex(),
            Json::make('Business Hours', 'business_hours')
                ->fields([
                    Text::make('Day'),
                    Text::make('Hours'),
                ])
                ->hideOnIndex(),
            
            // Social Media
            Text::make('Facebook URL', 'facebook_url')
                ->hideOnIndex(),
            Text::make('Twitter URL', 'twitter_url')
                ->hideOnIndex(),
            Text::make('LinkedIn URL', 'linkedin_url')
                ->hideOnIndex(),
            Text::make('Instagram URL', 'instagram_url')
                ->hideOnIndex(),
            
            // Emergency Banner
            Switcher::make('Emergency Banner Enabled', 'emergency_banner_enabled')
                ->sortable(),
            Textarea::make('Emergency Banner Text', 'emergency_banner_text')
                ->hideOnIndex(),
            
            // SEO
            Text::make('Meta Title', 'meta_title')
                ->hideOnIndex(),
            Textarea::make('Meta Description', 'meta_description')
                ->hideOnIndex(),
            Textarea::make('Meta Keywords', 'meta_keywords')
                ->hideOnIndex(),
            
            // Scripts
            Text::make('Google Analytics ID', 'google_analytics_id')
                ->hideOnIndex(),
            Textarea::make('Header Scripts', 'header_scripts')
                ->hideOnIndex(),
            Textarea::make('Footer Scripts', 'footer_scripts')
                ->hideOnIndex(),
            Textarea::make('Footer Text', 'footer_text')
                ->hideOnIndex(),
        ];
    }

    public function rules(mixed $item): array
    {
        return [
            'site_name' => 'required|string|max:255',
            'site_tagline' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'business_hours' => 'nullable|array',
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'google_analytics_id' => 'nullable|string|max:50',
            'emergency_banner_enabled' => 'boolean',
            'emergency_banner_text' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string',
        ];
    }

    public function search(): array
    {
        return ['site_name', 'email'];
    }

    public function getActiveActions(): array
    {
        return ['view', 'update'];
    }
}
