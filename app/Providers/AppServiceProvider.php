<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domain\Events\Repositories\EventRepository;
use App\Infrastructure\Persistence\EloquentEventRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(EventRepository::class, EloquentEventRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
