<?php

namespace App\Providers;

use App\Models\Activity;
use App\Models\Article;
use App\Models\CaseStudy;
use App\Models\Client;
use App\Models\Faq;
use App\Models\Invoice;
use App\Models\JobOpening;
use App\Models\Lead;
use App\Models\Media;
use App\Models\Message;
use App\Models\Offering;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $logged = [Article::class, CaseStudy::class, Client::class, Faq::class, Invoice::class, JobOpening::class, Lead::class,
            Media::class, Message::class, Offering::class, Project::class, Testimonial::class, Ticket::class, User::class];
        foreach ($logged as $model) {
            foreach (['created', 'updated', 'deleted'] as $event) {
                $model::$event(function ($record) use ($event) {
                    // Sign-in tokens and read or star marks are not worth a line.
                    if ($event === 'updated' && ! array_diff(array_keys($record->getChanges()), ['remember_token', 'read', 'starred', 'updated_at'])) {
                        return;
                    }
                    $name = $record->name ?? $record->title ?? $record->subject ?? $record->question ?? $record->author ?? $record->id;
                    $kind = strtolower(trim(preg_replace('/(?<!^)[A-Z]/', ' $0', class_basename($record))));
                    Activity::record("$event $kind", (string) $name);
                });
            }
        }

        Gate::define('page', fn (User $user, string $page) => $user->canOpen($page));
        Gate::define('manage-access', fn (User $user) => $user->role === 'Super Admin');
    }
}
