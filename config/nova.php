<?php

use Laravel\Nova\Actions\ActionResource;
use Laravel\Nova\Http\Middleware\Authenticate;
use Laravel\Nova\Http\Middleware\Authorize;
use Laravel\Nova\Http\Middleware\BootTools;
use Laravel\Nova\Http\Middleware\DispatchServingNovaEvent;
use Laravel\Nova\Http\Middleware\HandleInertiaRequests;
use Spatie\ResponseCache\Middlewares\DoNotCacheResponse;

return [

    /*
    |--------------------------------------------------------------------------
    | Nova License Key
    |--------------------------------------------------------------------------
    |
    | The following configuration option contains your Nova license key. On
    | non-local domains, Nova will verify that the Nova installation has
    | a valid license associated with the application's active domain.
    |
    */

    'license_key' => env('NOVA_LICENSE_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Nova App Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application. This value is used when the
    | framework needs to display the name of the application within the UI
    | or in other locations. Of course, you're free to change the value.
    |
    */

    'name' => env('NOVA_APP_NAME', env('APP_NAME')),

    'brand' => [
        'logo' => '<svg class="h-8 w-auto" xmlns="http://www.w3.org/2000/svg" xml:space="preserve" x="0" y="0" enable-background="new 0 0 583.8 101.5" version="1.1" viewBox="0 0 583.8 101.5">
                <path fill="#629ce4" d="M190.9 0c13.9 0 25 4.6 33.2 13.8 8.2 9.2 11.5 20.9 10 35-1.5 14.1-7.1 25.8-16.7 35S196 97.6 181.9 97.6c-14 0-25.5-4.5-34.4-13.4s-12.7-20.4-11.2-34.4c1.3-13.7 7.7-26.3 18-35.4C164.2 5 177.3-.1 190.9 0z"></path>
                <path fill="#629ce4" d="M222.3 57.5s-7.7 30.7 0 36.1-4 14.6-29.6 0"></path>
                <path fill="#196664" d="M26.5 55.3c0 2.4.8 4.9 3.5 5.3 4.8-1.1 3.6-7.9 3.6-10.6 0-2.2 0-4.5.1-6.7.2-3.4 0-6.8 0-10.3.9-.8 2.1-1.2 3.3-1.1 2.6 0 3.2-.5 5.5 1 .4.2 0 2 0 2.3v4c.2 6.2 0 12.1-.5 18.3-.2 1.9.1 4.2-1.1 5.8l-1.8 2.4c-2 2.6-4.3 3-7.4 3.1-2.2.1-5.1.2-7.2-.7-1.6-.8-2.9-1.9-3.9-3.4-1.6-2.2-2.3-5.1-2.2-8.7 2.1-1.4 7.5-1 8.1-.7zm25.7-5.2c0-3.6.9-7.2 2.6-10.4 3.6-6.1 9.6-8.6 16.5-7.7 4 .6 7.7 2.6 10.3 5.7 1.2 1.4 2.2 2.9 2.9 4.6 1.4 3.4 1.9 7.1 1.5 10.7-.3 2-.8 3.9-1.6 5.8-.6 1.4-1.5 2.7-2.4 3.9-.8 1-2.2 1.9-2.7 2.9-.9 1.5-2.8 2-4.4 2.4-1.7.6-3.5.9-5.3 1.2-3.6.1-7.2-.9-10.2-2.9-5-3.7-7.2-9.5-7.1-15.5l-.1-.7zm16.5 11.2c3.8-.2 7.2-1.8 8.6-5.7 1.2-3.2 1.4-7.4-.3-10.5-1.5-2.5-4.6-5.1-7.7-5.1-3 .1-5.8 1.6-7.5 4.1-.9 1.3-1.6 2.8-1.9 4.3-.5 3.4-.2 8 2.6 10.5 1.5 1.4 3.3 2.2 5.3 2.4h.9zm47.8-27.8c.1-.5.2-.8 1.1-.9.8-.1 1.6 0 2.4.1 1.9-.1 3.8-.1 5.7 0-2.4 5.5-3.8 8.8-5.2 11.3-1.2 2.3-2.4 4.6-3.7 6.8s-1.5 4.2-2.2 6.5c-.2 1.3-.3 2.6-.2 3.9.1 1.9-.2 2.7-.2 4.6l.1 1.5c-2 1.5-4.2 1.2-6.3 1.1-1.1 0-2.1-.4-2.8-1.1-.3-.3 0-2.4 0-2.9 0-.9.1-.7.1-1.6.1-1.3 0-2.6-.3-3.9-.2-1.1-.5-2.2-.9-3.3-.8-2.8-2-5.5-3.5-8-1.9-3.2-3.3-6.8-5.4-10-.7-1-1.6-1.8-1.5-3 0-.4-.1-.8-.2-1.3 1.5-1 3.1-.6 4.6-.7 1.5 0 3 .2 4.5.5.5 0 1.6 2.8 1.9 3.3.6 1 1 2 1.5 3 1.4 3.3 2.7 6.7 3.7 10.1 1-3.1 2.2-6.2 3.7-9.2 1.1-2 1.7-3.9 2.8-5.9.3-.2.3-.6.3-.9zm140.4-.6c0 5.7-.1 12.4-.4 18.2-.1 1.9 0 3.9.1 5.8 0 1 .1 2.9 1.1 3.5.8.5 2 .3 2.8.3 1.2 0 2.4 0 3.6-.1 1.1-.1 2.7-.5 3.3.7.6 1 .1 2.7.1 3.8 0 2-.2 3-2.5 3.2-2.4.1-4.8 0-7.2-.2-1.7 0-3.4.2-5.1.2-1.1-.1-3.3-.1-3.8-1.1-.2-.5-.3-1.1-.3-1.7-.3-5.2.4-10.4.3-15.6s-1-10.2-.4-15.3c.1-.5.2-1.1.4-1.7 1.8-.4 3.6-.6 5.4-.5l2.6.5zm36.5 29.8c-.8 0-1.5-.2-2.2-.2-2 0-4 .1-5.9 0-1 0-1.2.2-1.5 1.1-.4 1.2-.6 2.9-1.5 3.8-.8.8-2 .6-2.9.6s-5.3.4-4.7-1.5l.6-2.4c1.4-4 2.5-8.1 4-12 .4-1.2.8-2.3 1.3-3.5 1.6-4.5 2.5-9.3 4.3-13.7.3-.7.8-1.4 1.3-2 1.9-.3 3.8-.4 5.7-.2.7 0 1.3.4 1.6 1.1 2.8 6 3.4 12.6 5.2 18.9.5 1.9 1.2 3.7 1.8 5.6.9 2.6 1.4 5.3 2.1 8 .2 1 .2 1.8-1 1.8-1.8 0-3.4.2-5.4.2-1.1 0-1.7-.3-1.9-1.4l-.9-4.2zm-7.1-8.2c1.7.2 3.5.2 5.2.2-.5-3.5-1.3-7-2.4-10.4 0 0-2.9 9.6-2.8 10.2zm48.3-21.7c1.9-.1 3.7-.6 5.5-.3 1 .2 2.1-.2 3.2.5-.2.3-.2.6-.2.9.1 4.6-.5 9.2-.4 13.8.1 6.8-.1 13.5-.5 20.2 0 0 0 .1-.1.2-.9.3-1.9.4-2.8.2-1.9-.1-3.7-.1-5.8-.1-.4-.6-.8-1.2-1.1-1.9-.5-.9-1.1-1.7-1.6-2.4-1.1-1.6-2.2-3.1-3.3-4.7-1.9-2.9-4-5.7-6.2-8.5-.3 6.5-.3 9.3-.3 10.8-.1 1.9-.1 3.8-.1 5.8 0 .2-.1.5-.1.7-1.6.8-3.2.4-4.8.5-1.1 0-3.1.2-3.6-1-.5-1 .2-2.1.2-3.1V50.8l-.1-5.6c0-2-.1-3.9-.1-5.8s.1-4.2-.1-6.3c1.7-.3 3.4-.4 5.1-.5 1.1 0 2.1.1 3.2.3 1.6 2.9 3.4 5.7 5.5 8.4 2.4 3.1 4.9 7.3 8.4 11.2.4-5 .5-9.9.2-14.9 0-.9-.1-1.8-.2-2.7-.2-.8-.1-1.4.1-2.1zM385.9 58c-1.8 4.7-1.3 6.2-7.4 9.3-5.5 2.5-11.8 2-16.8-1.4-5-3.7-7.1-9.5-7.1-15.6v-.5c0-3.6.9-7.2 2.5-10.4 3.6-6.1 9.6-8.1 16.6-7.2 4 .4 7.7 2.3 10.3 5.2.2.2.4.4.5.6-.6 2.9-2.6 5.3-5.3 6.5-1.6-2.6-4.4-4.2-7.5-4.4-2.9-.1-5.7 1.2-7.5 3.6-1 1.3-1.6 2.8-2 4.4-.5 3.4-.1 8.1 2.6 10.5 1.6 1.7 3.9 2.7 6.2 2.7 3.9 0 6.1-1.6 7-5.9-2.1 0-10.1.3-10.4-.7-.1-.4-.2-.8-.1-1.3v-5c0-.2 10.1-.3 11-.3h5.2c1.3 0 2.1-.2 2.3 1.2.5 3 .4 5.9-.1 8.7zM415 32.6c.1-.1.2-.2.4-.3.8-.4 2.3-.1 3.1-.2 1.8 0 4.4-.6 4.5 2.1l.1 13.3c0 4.1 1 9-.7 13-1.1 2.4-2.8 4.4-5 5.9-1.2.8-2.5 1.4-3.9 1.9-4.6 1.1-9.3.2-13.2-2.4-2.4-1.5-3.2-3.6-3.8-6.2-.9-3.5-.6-22.4-.6-25.6 0-1.3 2.3-1.8 4.8-1.8 1-.1 2 .1 2.8.6.6.4.5 1.8.5 2.3-.3 3.5-.4 7.1-.2 10.7 0 3.4-.6 6.9.1 10.2.3 1.2.9 2.4 1.8 3.2 1.9 1.6 4.7 1.7 6.7.2 2.3-1.9 2.6-5.1 2.7-8 0-3.2-.1-6.3-.1-9.6 0-2.3 0-4.7-.1-7-.1-.6-.3-1.7.1-2.3zm35.8 30.1c-.8 0-1.5-.2-2.2-.2-2 0-4 .1-5.9 0-1 0-1.2.2-1.5 1.1-.4 1.2-.6 2.9-1.5 3.8-.8.8-2 .6-2.9.6s-5.3.4-4.7-1.5c.3-.8.4-1.6.7-2.4 1.4-4 2.5-8.1 4-12 .4-1.2.8-2.3 1.3-3.5 1.6-4.5 2.5-9.3 4.3-13.7.3-.7.8-1.4 1.3-2 1.9-.3 3.8-.4 5.7-.2.7 0 1.3.4 1.6 1.1 2.8 6 3.4 12.6 5.2 18.9.6 1.9 1.2 3.7 1.8 5.6.9 2.6 1.4 5.3 2.1 8 .2 1 .2 1.8-1 1.8-1.8 0-3.4.2-5.4.2-1.2 0-1.7-.3-1.9-1.4l-1-4.2zm-7.1-8.2c1.7.2 3.5.2 5.2.2-.5-3.5-1.3-7-2.4-10.4 0 0-2.9 9.6-2.8 10.2zM499 58c-1.8 4.7-1.3 6.2-7.4 9.3-5.5 2.5-11.8 2-16.8-1.4-5-3.7-7.1-9.5-7.1-15.6v-.5c0-3.6.9-7.2 2.6-10.4 3.6-6.1 9.6-8.1 16.6-7.2 4 .4 7.7 2.3 10.3 5.2.2.2.4.4.5.6-.6 2.9-2.6 5.4-5.3 6.5-1.6-2.6-4.4-4.2-7.5-4.4-2.9-.1-5.7 1.2-7.5 3.6-1 1.3-1.6 2.8-2 4.4-.5 3.4-.1 8.1 2.6 10.5 1.6 1.7 3.8 2.7 6.2 2.7 3.9 0 6.1-1.6 7-5.9-2.1 0-10.1.3-10.4-.7-.1-.4-.2-.8-.1-1.3v-5c0-.2 10.1-.3 11-.3h5.2c1.3 0 2.1-.2 2.3 1.2.4 3 .3 5.9-.2 8.7zm19 1.8c.1.9 5.3.4 5.9.3 1.9-.1 4.4-.5 5.9 0 .3 1.8-.2 3.2-.2 4.3 0 1.1.1 3.1-1 3.1-4.4 0-9.1.1-11.4.2-2.2.2-7.1-.3-7.1-1.1 0-.3 0-.6.1-.9-.2-6.2-.3-12.5-.1-18.7 0-1.7.1-3.9 0-5.5-.1-2.6 0-5.2 0-7.8 0-1.9 6.1-1.7 7.7-1.7 3.4.1 9-.6 12.2.7.5 2.1.5 4.3 0 6.4-.8.4-1.8.5-2.7.5-.8 0-8 0-8.8.1-1.1 0-1.1.3-1.1 3.7 0 2 0 3.1 1.3 3.4 2-.1 9.6-.2 9.7.3.4 1.8.8 4.3.2 6s-2.2 1.3-4.1 1.3-5.7.2-6.6.2c-.2 1.8-.1 3.5.1 5.2zm20.3 2.9c.7-1.3 1.5-2.5 2.3-3.6 1.3-1.5 2.2-1.7 3.7-.3 1.3 1.3 3 2.2 4.7 2.7 2 .6 5 .6 5.7-1.8.7-2.7-2.3-3.6-4.1-4.7-2.4-1.5-5-2.7-7.2-4.4-1.2-.9-2.2-2.1-2.9-3.4-.8-1.7-1.1-3.6-1-5.4.2-6.3 5.3-9.1 10.2-9.7 4.3-.5 8.4 0 11.3 3.6.5.7 1.4 1.4 1.3 2.3-.3.7-.6 1.4-1.1 2-.5.8-1.5 3.2-2.5 3.4-1.3-1.4-2.9-2.5-4.6-3.3-1.5-.6-3.1-.7-4.7-.2-.9.5-1.5 1.4-1.7 2.4-.3 2.2 2 3.8 4.2 4.9 4.5 2.3 9.9 4.4 11 10 .3 1.5.3 3.1 0 4.6-.5 1.3-1.1 2.5-2 3.6-.6 1.1-1.4 1.9-2.5 2.5-4.7 2.2-11.3 1.7-15.8-.7-1.2-.7-2.4-1.5-3.4-2.5-.8-.9-1.2-1.6-.9-2z"></path>
                <path fill="#fff" d="M150.4 50.4c0-3.6.9-7.1 2.6-10.3 3.6-6.1 9.5-8.5 16.4-7.7 4 .6 7.6 2.6 10.2 5.7 1.2 1.3 2.2 2.9 2.9 4.5 1.4 3.3 1.9 7 1.4 10.6-.3 2-.8 3.9-1.6 5.8-.6 1.4-1.4 2.7-2.4 3.9-.8 1-2.1 1.9-2.7 2.9-.9 1.5-2.8 2-4.4 2.4-1.7.6-3.5.9-5.3 1.2-3.6.1-7.2-.9-10.2-2.9-5-3.7-7.1-9.4-7-15.4l.1-.7zm16.4 11.1c3.8-.2 7.1-1.8 8.6-5.7 1.2-3.2 1.4-7.3-.4-10.4-1.5-2.5-4.6-5-7.6-5.1-3 0-5.7 1.5-7.4 4-.9 1.3-1.6 2.8-1.9 4.3-.5 3.4-.1 8 2.6 10.5 1.4 1.4 3.3 2.2 5.3 2.4h.8zm36.4-6.6c0 2.8.1 11.3.1 13.2-3.1 0-7.8.2-7.8-.6 0-.3 0-.6.1-.9-.1-6.2-.3-13-.1-19.2 0-1.7.1-3.8 0-5.5-.2-2.5 0-5.2 0-7.7 0-1.9 6-1.7 7.6-1.7 3.4.1 7.4-.6 10.6.7.5 2.1.5 4.3.1 6.3-.8.4-1.7.5-2.6.5-.8 0-6.4 0-7.2.1-1.1 0-1.1.3-1.1 3.7 0 2-.1 3.1 1.2 3.3 2-.1 8-.2 8.1.2.4 1.8.9 4.2.2 6s-2.2 1.3-4.1 1.3-4.2.3-5.1.3z"></path>
                <circle fill="#ffd800" cx="579" cy="62.6" r="4.8"></circle>
                <circle fill="#ffd800" cx="4.8" cy="62.6" r="4.8"></circle>
            </svg>',

        'name' => env('Joy of Languages'),
        'colors' => [
            // "400" => "255, 0, 0, 1",
            "500" => "111, 155, 222",
            // "600" => "0, 255, 0, 0.75",
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Nova Domain Name
    |--------------------------------------------------------------------------
    |
    | This value is the "domain name" associated with your application. This
    | can be used to prevent Nova's internal routes from being registered
    | on subdomains which do not need access to your admin application.
    |
    */

    'domain' => env('NOVA_DOMAIN_NAME', null),

    /*
    |--------------------------------------------------------------------------
    | Nova Path
    |--------------------------------------------------------------------------
    |
    | This is the URI path where Nova will be accessible from. Feel free to
    | change this path to anything you like. Note that this URI will not
    | affect Nova's internal API routes which aren't exposed to users.
    |
    */

    'path' => '/nova',

    /*
    |--------------------------------------------------------------------------
    | Nova Authentication Guard
    |--------------------------------------------------------------------------
    |
    | This configuration option defines the authentication guard that will
    | be used to protect your Nova routes. This option should match one
    | of the authentication guards defined in the "auth" config file.
    |
    */

    'guard' => env('NOVA_GUARD', null),

    /*
    |--------------------------------------------------------------------------
    | Nova Password Reset Broker
    |--------------------------------------------------------------------------
    |
    | This configuration option defines the password broker that will be
    | used when passwords are reset. This option should mirror one of
    | the password reset options defined in the "auth" config file.
    |
    */

    'passwords' => env('NOVA_PASSWORDS', null),

    /*
    |--------------------------------------------------------------------------
    | Nova Route Middleware
    |--------------------------------------------------------------------------
    |
    | These middleware will be assigned to every Nova route, giving you the
    | chance to add your own middleware to this stack or override any of
    | the existing middleware. Or, you can just stick with this stack.
    |
    */

    'middleware' => [
        'web',
        HandleInertiaRequests::class,
        DispatchServingNovaEvent::class,
        BootTools::class,
        DoNotCacheResponse::class,
    ],

    'api_middleware' => [
        'nova',
        Authenticate::class,
        Authorize::class,
        \App\Http\Middleware\RememberAdmin::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Nova Pagination Type
    |--------------------------------------------------------------------------
    |
    | This option defines the visual style used in Nova's resource pagination
    | views. You may select between "simple", "load-more", and "links" for
    | your applications. Feel free to adjust this option to your choice.
    |
    */

    'pagination' => 'simple',

    /*
    |--------------------------------------------------------------------------
    | Nova Storage Disk
    |--------------------------------------------------------------------------
    |
    | This configuration option allows you to define the default disk that
    | will be used to store files using the Image, File, and other file
    | related field types. You're welcome to use any configured disk.
    |
     */

    'storage_disk' => env('NOVA_STORAGE_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Nova Currency
    |--------------------------------------------------------------------------
    |
    | This configuration option allows you to define the default currency
    | used by the Currency field within Nova. You may change this to a
    | valid ISO 4217 currency code to suit your application's needs.
    |
    */

    'currency' => 'USD',

    /*
    |--------------------------------------------------------------------------
    | Branding
    |--------------------------------------------------------------------------
    |
    | These configuration values allow you to customize the branding of the
    | Nova interface, including the primary color and the logo that will
    | be displayed within the Nova interface. This logo value must be
    | the absolute path to an SVG logo within the local filesystem.
    |
    */

    // 'brand' => [
    //     'logo' => resource_path('/img/example-logo.svg'),

    //     'colors' => [
    //         "400" => "24, 182, 155, 0.5",
    //         "500" => "24, 182, 155",
    //         "600" => "24, 182, 155, 0.75",
    //     ]
    // ],

    /*
    |--------------------------------------------------------------------------
    | Nova Action Resource Class
    |--------------------------------------------------------------------------
    |
    | This configuration option allows you to specify a custom resource class
    | to use for action log entries instead of the default that ships with
    | Nova, thus allowing for the addition of additional UI form fields.
    |
    */

    'actions' => [
        'resource' => ActionResource::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Nova Impersonation Redirection URLs
    |--------------------------------------------------------------------------
    |
    | This configuration option allows you to specify a URL where Nova should
    | redirect an administrator after impersonating another user and a URL
    | to redirect the administrator after stopping impersonating a user.
    |
    */

    'impersonation' => [
        'started' => '/',
        'stopped' => '/',
    ],

];
