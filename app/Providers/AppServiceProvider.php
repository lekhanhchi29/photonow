<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Đăng ký AI Service
        $this->app->bind(
            \App\Services\AI\Contracts\AIServiceInterface::class,
            \App\Services\AI\PythonAIService::class // <-- Gọi AI Python ở port 8001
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
