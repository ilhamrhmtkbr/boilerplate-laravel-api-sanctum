<?php

declare(strict_types=1);

namespace App\Presentation\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Memilih bahasa pesan (id / en) dari header Accept-Language. */
final class SetApiLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale(self::pick($request));

        return $next($request);
    }

    public static function pick(Request $request): string
    {
        // Yang pertama di daftar dipakai bila header kosong atau bahasanya lain.
        $default = (string) config('ddd.locale', 'en');

        return (string) $request->getPreferredLanguage(array_values(array_unique([$default, 'id', 'en'])));
    }
}
