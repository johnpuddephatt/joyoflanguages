<?php

namespace App\Providers;

use App\Support\AdminCookie;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [SendEmailVerificationNotification::class],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        Event::listen(Logout::class, fn () => AdminCookie::forget());

        \Outl1ne\NovaSettings\Models\Settings::observe(
            \App\Observers\SettingsObserver::class
        );
        \Outl1ne\MenuBuilder\Models\MenuItem::observe(
            \App\Observers\MenuObserver::class
        );
        \Outl1ne\MenuBuilder\Models\Menu::observe(
            \App\Observers\MenuObserver::class
        );
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}
