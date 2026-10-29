<?php

namespace App\Providers;

use App\Models\AllowanceInformation;
use App\Models\ToeslagRequest;
use App\Policies\ToeslagRequestPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $allowances = config('toeslagen.allowances', []);

        if (Schema::hasTable('allowance_information')) {
            AllowanceInformation::query()->get()->each(function (AllowanceInformation $information) use (&$allowances): void {
                if (isset($allowances[$information->slug])) {
                    $allowances[$information->slug] = array_merge($allowances[$information->slug], $information->only(['name', 'category', 'intro']));
                }
            });
        }

        Gate::policy(ToeslagRequest::class, ToeslagRequestPolicy::class);
        config(['toeslagen.allowances' => $allowances]);
        View::share('allowances', $allowances);
        View::share('faqs', config('toeslagen.faqs', []));
    }
}
