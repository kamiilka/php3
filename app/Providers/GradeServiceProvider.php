<?php

namespace App\Providers;

use App\Contracts\GradeCalculatorInterface;
use App\Services\GradeCalculator;
use Illuminate\Support\ServiceProvider;

class GradeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(GradeCalculatorInterface::class, GradeCalculator::class);
        // For the lab report demo, switch the line above to MockGradeCalculator::class.
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
