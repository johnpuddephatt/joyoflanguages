<?php

namespace Manogi\Tiptap;

use Illuminate\Support\ServiceProvider;
use Laravel\Nova\Events\ServingNova;
use Laravel\Nova\Nova;

class FieldServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // The upstream upload routes are deliberately not registered: they had no
        // authentication (CVE-2025-54082) and this site doesn't use the image or
        // file buttons.

        $this->loadJsonTranslationsFrom(__DIR__.'/../resources/lang');

        Nova::serving(function (ServingNova $event) {
            Nova::provideToScript([
                'tiptapTranslations' => $this->translations(),
            ]);

            Nova::script('tiptap', __DIR__.'/../dist/js/field.js');
            Nova::style('tiptap', __DIR__.'/../dist/css/tiptap.css');
        });
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('tiptap-content-blocks', function () {
            return new TiptapContentBlocks();
        });
    }

    private function translations()
    {
        $file = resource_path('lang/vendor/nova-tiptap/'.app()->getLocale().'.json');

        if (! is_readable($file)) {
            $file = base_path('vendor/manogi/nova-tiptap/resources/lang/'.app()->getLocale().'.json');
        }

        if (is_readable($file)) {
            $json = json_decode(file_get_contents($file));

            return is_object($json) ? $json : [];
        }

        return [];
    }
}
