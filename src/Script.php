<?php

namespace Plandalf\Twill;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Vite;

final class Script
{
    public static function preview(): bool
    {
        return request()->routeIs(config('twill.admin_route_name_prefix', 'twill.').'*');
    }

    public function handle($request, $next)
    {
        $response = $next($request);
        if (! $response instanceof Response || self::preview() || ! $response->isSuccessful() ||
        ! str_starts_with((string) $response->headers->get('Content-Type'), 'text/html') ||
        ! ($request->attributes->get('plandalf.used') || config('plandalf.load_on_every_page'))) {
            return $response;
        }

        $html = $response->getContent();
        $position = strripos($html, '</body>');
        $script = app(Markup::class)->script(class_exists(Vite::class) && method_exists(Vite::getFacadeRoot(), 'cspNonce') ? Vite::cspNonce() : null);
        $response->setContent(substr_replace($html, $script, $position === false ? strlen($html) : $position, 0));
        $response->headers->remove('Content-Length');

        return $response;
    }
}
