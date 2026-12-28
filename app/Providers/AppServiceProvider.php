<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Support\ServiceProvider;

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
        FileUpload::configureUsing(function (FileUpload $component): void {
            $component->disk('public');
        });

        ImageColumn::configureUsing(function (ImageColumn $component): void {
            $component->disk('public');
        });
        Paginator::useBootstrapFive();
    }
}