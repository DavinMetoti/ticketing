<?php

namespace App\Providers\Auth;

use App\Contrats\Auth\LoginRepositoryInterface;
use App\Contrats\Auth\RegisterRepositoryInterface;
use App\Repositories\Auth\LoginRepository;
use App\Repositories\Auth\RegisterRepository;
use Illuminate\Support\ServiceProvider;

class AuthProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            LoginRepositoryInterface::class,
            LoginRepository::class
        );

        $this->app->bind(
            RegisterRepositoryInterface::class,
            RegisterRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
