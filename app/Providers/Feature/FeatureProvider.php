<?php

namespace App\Providers\Feature;

use Illuminate\Support\ServiceProvider;

use App\Contrats\Features\ProductRepositoryInterface;
use App\Contrats\Features\StageRepositoryInterface;
use App\Contrats\Features\TicketRepositoryInterface;

use App\Repositories\Features\ProductRepository;
use App\Repositories\Features\StageRepository;
use App\Repositories\Features\TicketRepository;

class FeatureProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            ProductRepositoryInterface::class, 
            ProductRepository::class
        );

        $this->app->bind(
            StageRepositoryInterface::class,
            StageRepository::class
        );

        $this->app->bind(
            TicketRepositoryInterface::class,
            TicketRepository::class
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
