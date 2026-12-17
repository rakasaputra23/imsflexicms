<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Bahasa situs publik diambil dari session (default: Indonesia). */
class SetLocale
{
    public const LOCALES = ['id', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', 'id');

        app()->setLocale(in_array($locale, self::LOCALES, true) ? $locale : 'id');

        return $next($request);
    }
}
