<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Apply the locale stored in the session by the language switch.
     * Without one, the default from APP_LOCALE (config app.locale) applies.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale');

        if (is_string($locale) && array_key_exists($locale, config('app.available_locales', []))) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}
