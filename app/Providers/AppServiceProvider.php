<?php

namespace App\Providers;

use App\Facades\CheckAuthorization;
use App\Facades\Services\CheckAuthorizationFacadeService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CheckAuthorization::class, CheckAuthorizationFacadeService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->app->register(RepositoryServiceProvider::class);
        $this->setQueryLogs();
    }

    private function setQueryLogs(): void
    {
        // DB::listen(function ($query) {
        //     File::append(
        //         path: storage_path('/logs/query.log'),
        //         data: $query->sql . ' [' . implode(', ', $query->bindings) . ']' . PHP_EOL
        //     );
        // });
    }
}
