<?php

namespace App\Providers;

// Repositories Interfaces imports
use App\Contracts\Repositories\{
    CustomerRepositoryInterface,
    ReferralRepositoryInterface,
    EmployeeRepositoryInterface,
    PointRepositoryInterface,
    ReferralPointRuleRepositoryInterface,
};

// Repositories imports
use App\Repositories\{
    CustomerRepository,
    ReferralRepository,
    EmployeeRepository,
    PointRepository,
    ReferralPointRuleRepository,
};

// Services Interfaces imports
use App\Contracts\Services\{
    CustomerServiceInterface,
    ReferralServiceInterface,
    EmployeeServiceInterface,
    PointServiceInterface,
    ReferralPointRuleServiceInterface,
};

// Services imports
use App\Services\{
    CustomerService,
    ReferralService,
    EmployeeService,
    PointService,
    ReferralPointRuleService,
};


use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

       // Repositories

        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
        $this->app->bind(ReferralRepositoryInterface::class, ReferralRepository::class);
        $this->app->bind(EmployeeRepositoryInterface::class, EmployeeRepository::class);
        $this->app->bind(PointRepositoryInterface::class, PointRepository::class);
        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
        $this->app->bind(ReferralPointRuleRepositoryInterface::class, ReferralPointRuleRepository::class);




        // Services

        $this->app->bind(ReferralServiceInterface::class, ReferralService::class);
        $this->app->bind(EmployeeServiceInterface::class, EmployeeService::class);
        $this->app->bind(PointServiceInterface::class, PointService::class);
        $this->app->bind(CustomerServiceInterface::class, CustomerService::class);
        $this->app->bind(ReferralPointRuleServiceInterface::class, ReferralPointRuleService::class);


    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}