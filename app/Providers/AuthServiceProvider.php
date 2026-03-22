<?php

namespace App\Providers;

use App\Models\QuestionBankItem;
use App\Models\Submission;
use App\Models\Survey;
use App\Policies\QuestionBankItemPolicy;
use App\Policies\SubmissionPolicy;
use App\Policies\SurveyPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Survey::class => SurveyPolicy::class,
        Submission::class => SubmissionPolicy::class,
        QuestionBankItem::class => QuestionBankItemPolicy::class,
        // You can register more model policies here...
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // You can define gates here if needed...
    }
}