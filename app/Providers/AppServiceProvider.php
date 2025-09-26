<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\MenuItem;

class AppServiceProvider extends ServiceProvider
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
        // Share menu items with all frontend views
        View::composer('*', function ($view) {
            if (!request()->is('admin/*')) {
                $menuItems = MenuItem::main()
                    ->visible()
                    ->ordered()
                    ->with('visibleChildren')
                    ->get();
                    
                $view->with('globalMenuItems', $menuItems);
            }
        });
    }
}
