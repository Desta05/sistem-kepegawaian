<?php

namespace App\Providers;

use App\Models\Employee;
use App\Models\PerformanceEvaluation;
use App\Policies\EmployeePolicy;
use App\Policies\PerformanceEvaluationPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Employee::class => EmployeePolicy::class,
        PerformanceEvaluation::class => PerformanceEvaluationPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
