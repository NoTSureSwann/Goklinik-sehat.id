<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Kunjungan;
use App\Observers\KunjunganObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Core\Ports\AIEnginePort::class,
            \App\Core\Adapters\GroqAIEngineAdapter::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Kunjungan::observe(KunjunganObserver::class);
    }
}
