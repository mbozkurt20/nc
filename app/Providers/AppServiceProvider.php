<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Job;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $settings = Setting::first();
        $jobs = Job::get();

        View::share('settings',$settings);
        View::share('jobs',$jobs);

    }
}
