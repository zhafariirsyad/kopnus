<?php

namespace App\Providers;

use App\Repositories\WalletRepository;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Interface\WalletRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            WalletRepositoryInterface::class,
            WalletRepository::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
