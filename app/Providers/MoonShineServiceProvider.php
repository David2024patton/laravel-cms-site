<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;
use MoonShine\Contracts\MenuManager\MenuManagerContract;
use MoonShine\MenuManager\MenuGroup;
use MoonShine\MenuManager\MenuItem;
use App\MoonShine\Resources\BlogResource;
use App\MoonShine\Resources\PageResource;
use App\MoonShine\Resources\SiteSettingResource;
use App\MoonShine\Resources\NavigationMenuResource;
use MoonShine\Laravel\Resources\MoonShineUserResource;
use MoonShine\Laravel\Resources\MoonShineUserRoleResource;

class MoonShineServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register ALL resources (including MoonShine's default ones)
        app(CoreContract::class)->resources([
            // MoonShine default resources
            MoonShineUserResource::class,
            MoonShineUserRoleResource::class,
            
            // Custom resources
            SiteSettingResource::class,
            NavigationMenuResource::class,
            BlogResource::class,
            PageResource::class,
        ]);

        // Register menu items
        app(MenuManagerContract::class)->add([
            MenuGroup::make('Site Management', [
                MenuItem::make('Site Settings', SiteSettingResource::class),
                MenuItem::make('Navigation Menu', NavigationMenuResource::class),
            ]),
            MenuGroup::make('Content Management', [
                MenuItem::make('Blog Posts', BlogResource::class),
                MenuItem::make('Pages', PageResource::class),
            ]),
        ]);
    }
}
