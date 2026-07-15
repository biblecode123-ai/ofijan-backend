<?php

namespace App\Providers;

use App\Models\Topic;
use App\Models\Question;
use App\Observers\TopicObserver;
use App\Observers\QuestionObserver;
use App\Services\AI\AIProviderInterface;
use App\Services\AI\OpenAIService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(AIProviderInterface::class, OpenAIService::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        // Register observers to enforce database relationship constraints
        Topic::observe(TopicObserver::class);
        Question::observe(QuestionObserver::class);
    }
}
