<?php

declare(strict_types=1);

namespace App\Presentation\Http\Middleware;

use App\Helpers\ResponseApiHelper;
use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckSanctumCookie Middleware
 *
 * Reads a Sanctum Personal Access Token from an httpOnly cookie named
 * 'sanctum_token', injects it as a Bearer Authorization header, then
 * delegates actual authentication to Laravel's built-in `auth:sanctum` guard.
 *
 * Security posture (equivalent to previous JWT cookie approach):
 *   - httpOnly  → JS cannot read the token (XSS-safe)
 *   - Secure    → HTTPS only in production
 *   - SameSite=Strict → CSRF-safe for cookie-based flows
 *   - Token stored in DB (personal_access_tokens) → revocable at any time
 *
 * Register in bootstrap/app.php (Laravel 11+):
 *   ->withMiddleware(function (Middleware $middleware) {
 *       $middleware->alias([
 *           'auth.sanctum' => \App\Presentation\Http\Middleware\CheckSanctumCookie::class,
 *       ]);
 *   })
 *
 * Register in app/Http/Kernel.php (Laravel 10):
 *   protected $routeMiddleware = [
 *       'auth.sanctum' => \App\Presentation\Http\Middleware\CheckSanctumCookie::class,
 *   ];
 */
class CheckSanctumCookie
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie('sanctum_token');

        if (empty($token)) {
            return $this->unauthenticated($request, 'No authentication token provided.');
        }

        // Inject as Bearer so the auth:sanctum guard can locate the token
        $request->headers->set('Authorization', 'Bearer ' . $token);

        // Validate token exists and has not expired
        $accessToken = PersonalAccessToken::findToken($token);

        if (!$accessToken) {
            return $this->unauthenticated($request, 'Invalid or revoked token.');
        }

        // Check optional Sanctum token expiration (config/sanctum.php → expiration)
        $expiration = config('sanctum.expiration');
        if ($expiration !== null && $accessToken->created_at->addMinutes($expiration)->isPast()) {
            $accessToken->delete();
            return $this->unauthenticated($request, 'Token has expired. Please login again.');
        }

        // Authenticate the user
        $user = $accessToken->tokenable;

        if (!$user) {
            return $this->unauthenticated($request, 'User not found.');
        }

        // Register with the auth guard
        auth()->setUser($user);
        $request->setUserResolver(fn () => $user);

        // Touch last_used_at (mirrors what Sanctum's own guard does)
        $accessToken->forceFill(['last_used_at' => now()])->save();

        return $next($request);
    }

    // ── Helpers ───────────────────────────────────────────────────

    private function unauthenticated(Request $request, string $message): Response
    {
        if ($request->expectsJson()) {
            return ResponseApiHelper::error($message, 401);
        }

        // Web route: redirect to login
        return redirect()->route('login')->withErrors(['auth' => $message]);
    }

    /**
     * Build an httpOnly Sanctum cookie.
     * Call this whenever you issue or rotate a token.
     *
     * @param  string   $token      The plainTextToken from createToken()
     * @param  int|null $minutes    Lifetime in minutes; null = session cookie
     */
    public static function makeSanctumCookie(string $token, ?int $minutes = null): \Symfony\Component\HttpFoundation\Cookie
    {
        // Default lifetime: follow config/sanctum.php → expiration (minutes), fall back to 120 min
        $ttl = $minutes ?? (int) config('sanctum.expiration', 120);

        return cookie(
            name:     'sanctum_token',
            value:    $token,
            minutes:  $ttl,
            path:     '/',
            domain:   null,
            secure:   app()->isProduction(), // HTTPS only in production
            httpOnly: true,
            raw:      false,
            sameSite: 'Strict',
        );
    }
}
