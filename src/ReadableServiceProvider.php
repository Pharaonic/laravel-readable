<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Readable;

use Illuminate\Support\ServiceProvider;
use Illuminate\View\Compilers\BladeCompiler;

class ReadableServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'readable');

        $this->callAfterResolving('blade.compiler', function (BladeCompiler $blade) {
            (new BladeDirectives)->register($blade);
        });

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../resources/lang' => $this->app->resourcePath('lang/vendor/readable'),
            ], ['pharaonic', 'laravel-readable', 'pharaonic-translations', 'readable-translations']);
        }
    }
}
