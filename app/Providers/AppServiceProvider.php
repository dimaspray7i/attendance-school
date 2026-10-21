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
        //
    }

    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer('layouts.app', function ($view) {
            if (auth()->check() && auth()->user()->isAdmin()) {
                $count = \Illuminate\Support\Facades\Schema::hasTable('student_submissions')
                    ? \App\Models\StudentSubmission::where('status', 'submitted')->count()
                    : 0;
                $view->with('pendingSubmissionsCount', $count);
            }
        });
    }
}
