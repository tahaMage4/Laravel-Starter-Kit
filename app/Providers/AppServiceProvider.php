<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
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
     * bootModelsDefaults function loads the protected $guarded = [] in all models throughout property-read annotations
     */
    public function boot(): void
    {
        $this->bootModelsDefaults();
        // if (config('app.https')) {
        //     URL::forceScheme('https');
        // }
    }

    private function bootModelsDefaults(): void
    {
        Model::unguard();
    }
}
