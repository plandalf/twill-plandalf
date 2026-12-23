<?php

namespace Plandalf\Twill;

use A17\Twill\TwillPackageServiceProvider;
use Illuminate\Support\Facades\Validator;

final class PlandalfServiceProvider extends TwillPackageServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/plandalf.php', 'plandalf');
    }

    public function boot(): void
    {
        $this->app->instance(Markup::class, new Markup(config('plandalf')));
        $this->publishes([__DIR__.'/../config/plandalf.php' => config_path('plandalf.php')], 'plandalf-config');
        $views = __DIR__.'/../resources/views';
        $this->loadViewsFrom($views.'/site/blocks', 'plandalf');
        $this->registerBlocksDirectory($views.'/admin', 'plandalf');
        Validator::extendImplicit('plandalf_link', fn ($key, $value) => Markup::slug($value) !== '', 'Missing or invalid Checkout link. Paste a Checkout URL or slug like course.');
        Validator::extend('plandalf_timer', fn ($key, $value) => Markup::slug($value, true) !== '', 'Invalid Timer slug. Enter a slug like spring.');
        $this->app['router']->pushMiddlewareToGroup('web', Script::class);
    }
}
