<?php

namespace App\Providers;

use App\Models\Topic;
use App\Models\Question;
use App\Observers\TopicObserver;
use App\Observers\QuestionObserver;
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
        // Register observers to enforce database relationship constraints
        Topic::observe(TopicObserver::class);
        Question::observe(QuestionObserver::class);
    }
}
