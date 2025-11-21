<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Ticket;
use App\Policies\TicketPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * Map models to policies (optional now, useful later for authorization)
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // Ticket::class => TicketPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Example of a Gate (optional)
        Gate::define('update-ticket', function ($user, $ticket) {
            return $user->id === $ticket->user_id || $user->role === 'admin';
        });
    }
}
