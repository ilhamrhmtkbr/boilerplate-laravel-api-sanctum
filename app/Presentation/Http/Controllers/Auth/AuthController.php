<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Auth;

use App\Application\Auth\Commands\LoginCommand;
use App\Application\Auth\Commands\LoginWithGoogleCommand;
use App\Application\Auth\Commands\LogoutCommand;
use App\Application\Auth\Commands\RefreshTokenCommand;
use App\Helpers\ResponseApiHelper;
use App\Models\User;
use App\Presentation\Http\Middleware\CheckSanctumCookie;
use App\Presentation\Http\Requests\Auth\GoogleLoginRequest;
use App\Presentation\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * AuthController — Laravel Sanctum Personal Access Token (PAT) edition.
 *
 * All tokens are stored in the personal_access_tokens table and delivered
 * to the client exclusively via an httpOnly + Secure + SameSite=Strict
 * cookie ('sanctum_token'), keeping the plaintext token out of JS reach.
 *
 * The Controller is intentionally thin: it maps HTTP in, delegates to an
 * Application Command, and maps the result back to an HTTP response. The
 * "how" of login/refresh/logout lives in Application\Auth\Commands.
 *
 * Endpoints:
 *   POST /auth/login              — email + password + reCAPTCHA
 *   POST /auth/login/google       — Google ID token + reCAPTCHA
 *   POST /auth/refresh            — rotate token (delete old, issue new)
 *   POST /auth/logout             — revoke token, clear cookie
 *   GET  /auth/me                 — current authenticated user
 */
class AuthController
{
    public function __construct(
        private readonly LoginCommand $loginCommand,
        private readonly LoginWithGoogleCommand $loginWithGoogleCommand,
        private readonly RefreshTokenCommand $refreshTokenCommand,
        private readonly LogoutCommand $logoutCommand,
    ) {}

    // ── Public endpoints ──────────────────────────────────────────

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = ($this->loginCommand)(
                email:          $request->string('email')->toString(),
                password:       $request->string('password')->toString(),
                recaptchaToken: $request->string('recaptcha_token')->toString(),
            );

            return $this->issueTokenResponse($result['token'], $result['user'], 'Login successful.');
        } catch (\Throwable $e) {
            return ResponseApiHelper::error($e);
        }
    }

    public function loginWithGoogle(GoogleLoginRequest $request): JsonResponse
    {
        try {
            $result = ($this->loginWithGoogleCommand)(
                idToken:        $request->string('id_token')->toString(),
                recaptchaToken: $request->string('recaptcha_token')->toString(),
            );

            return $this->issueTokenResponse($result['token'], $result['user'], 'Google login successful.');
        } catch (\Throwable $e) {
            return ResponseApiHelper::error($e);
        }
    }

    // ── Protected endpoints (auth.sanctum middleware required) ────

    public function logout(Request $request): JsonResponse
    {
        ($this->logoutCommand)($request->user());

        return ResponseApiHelper::success('Logged out successfully.')
            ->withCookie(Cookie::forget('sanctum_token'));
    }

    public function refresh(Request $request): JsonResponse
    {
        try {
            $result = ($this->refreshTokenCommand)($request->user());

            return $this->issueTokenResponse($result['token'], $result['user'], 'Token refreshed successfully.');
        } catch (\Throwable $e) {
            return ResponseApiHelper::error('Unable to refresh token. Please login again.', 401);
        }
    }

    public function me(Request $request): JsonResponse
    {
        return ResponseApiHelper::success('Authenticated user retrieved.', $request->user());
    }

    // ── Private Helpers ───────────────────────────────────────────

    /**
     * Build a JSON response that sets the Sanctum PAT as an httpOnly cookie.
     * The response body does NOT include the raw token — only meta info.
     * This is HTTP response shaping, not business logic, so it stays here.
     */
    private function issueTokenResponse(string $token, User $user, string $message): JsonResponse
    {
        $expiresIn = (int) config('sanctum.expiration', 120) * 60; // seconds

        return ResponseApiHelper::success($message, [
            'token_type' => 'httponly_cookie',
            'expires_in' => $expiresIn,
            'user'       => $user,
        ])->withCookie(CheckSanctumCookie::makeSanctumCookie($token));
    }
}
