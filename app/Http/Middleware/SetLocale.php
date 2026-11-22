<?php

namespace App\Http\Middleware;

use App\Models\Institution;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = auth()->user()?->locale;

        // Use institution default if the user has no preference.
        if (! in_array($locale, ['en', 'bn'], true)) {
            $locale = Institution::query()->value('default_locale');
        }

        // Final fallback.
        if (! in_array($locale, ['en', 'bn'], true)) {
            $locale = config('app.locale', 'en');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}