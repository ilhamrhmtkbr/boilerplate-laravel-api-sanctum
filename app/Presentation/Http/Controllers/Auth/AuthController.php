<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Auth;

use App\Application\Auth\Services\GoogleAuthService;
use App\Application\Auth\Services\RecaptchaService;
use App\Helpers\ResponseApiHelper;
use App\Models\User;
use App\Presentation\Http\Middleware\CheckSanctumCookie;
use App\Presentation\Http\Requests\Auth\GoogleLoginRequest;
use App\Presentation\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * AuthController — Laravel Sanctum Personal Access Token (PAT) edition.
 *
 * All tokens are stored in the personal_access_tokens table and delivered
 * to the client exclusively via an httpOnly + Secure + SameSite=Strict
 * cookie ('sanctum_token'), keeping the plaintext token out of JS reach.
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
        private readonly RecaptchaService  $recaptchaService,
        private readonly GoogleAuthService $googleAuthService,
    ) {}

    // ── Public endpoints ──────────────────────────────────────────

    /**
     * Login with email / password.
     * reCAPTCHA v3 is validated before credential check.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            // 1. Validate reCAPTCHA v3
            $this->recaptchaService->validate(
                token:  $request->string('recaptcha_token')->toString(),
                action: 'login',
            );

            // 2. Verify credentials
            $user = User::where('email', $request->input('email'))->first();

            if (!$user || !Hash::check($request->input('password'), $user->password)) {
                return ResponseApiHelper::error('Invalid email or password.', 401);
            }

            // 3. Revoke previous tokens with the same ability to prevent accumulation
            $user->tokens()->where('name', 'auth_token')->delete();

            // 4. Issue Sanctum Personal Access Token
            $token = $user->createToken('auth_token')->plainTextToken;

            return $this->issueTokenResponse($token, $user, 'Login successful.');

        } catch (\DomainException $e) {
            return ResponseApiHelper::error($e);
        } catch (\Throwable $e) {
            return ResponseApiHelper::error($e);
        }
    }

    /**
     * Login with Google Sign-In ID token.
     * Validates the Google token, then finds or creates a User record.
     */
    public function loginWithGoogle(GoogleLoginRequest $request): JsonResponse
    {
        try {
            // 1. Validate reCAPTCHA v3
            $this->recaptchaService->validate(
                token:  $request->string('recaptcha_token')->toString(),
                action: 'login_google',
            );

            // 2. Validate Google ID token → returns verified payload
            $payload = $this->googleAuthService->validateIdToken(
                $request->string('id_token')->toString()
            );

            // 3. Find or create user by google_sub (stable across email changes)
            $user = User::firstOrCreate(
                ['google_sub' => $payload['sub']],
                [
                    'name'              => $payload['name'],
                    'email'             => $payload['email'],
                    'avatar'            => $payload['picture'],
                    'email_verified_at' => now(),
                    'password'          => bcrypt(Str::random(40)), // unusable password for OAuth users
                    'google_sub'        => $payload['sub'],
                ]
            );

            // Sync email if updated on Google side
            if ($user->email !== $payload['email']) {
                $user->update(['email' => $payload['email']]);
            }

            // 4. Revoke previous google_auth tokens, then issue new one
            $user->tokens()->where('name', 'google_auth_token')->delete();
            $token = $user->createToken('google_auth_token')->plainTextToken;

            return $this->issueTokenResponse($token, $user, 'Google login successful.');

        } catch (\DomainException $e) {
            return ResponseApiHelper::error($e);
        } catch (\Throwable $e) {
            return ResponseApiHelper::error($e);
        }
    }

    // ── Protected endpoints (auth.sanctum middleware required) ────

    /**
     * Logout — revokes the current Sanctum token and clears the cookie.
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            // Revoke only the token used in this request
            $request->user()->currentAccessToken()->delete();
        } catch (\Throwable) {
            // Silent — cookie will be cleared regardless
        }

        return ResponseApiHelper::success('Logged out successfully.')
            ->withCookie(Cookie::forget('sanctum_token'));
    }

    /**
     * Refresh — rotates the Sanctum token.
     * Deletes the current token and issues a brand-new one.
     * Useful when you want short-lived tokens via config/sanctum.php → expiration.
     */
    public function refresh(Request $request): JsonResponse
    {
        try {
            $user      = $request->user();
            $tokenName = $user->currentAccessToken()->name ?? 'auth_token';

            // Revoke the current token
            $user->currentAccessToken()->delete();

            // Issue replacement token with the same name
            $newToken = $user->createToken($tokenName)->plainTextToken;

            return $this->issueTokenResponse($newToken, $user, 'Token refreshed successfully.');

        } catch (\Throwable $e) {
            return ResponseApiHelper::error('Unable to refresh token. Please login again.', 401);
        }
    }

    /**
     * Me — returns the currently authenticated user.
     */
    public function me(Request $request): JsonResponse
    {
        return ResponseApiHelper::success('Authenticated user retrieved.', $request->user());
    }

    // ── Private Helpers ───────────────────────────────────────────

    /**
     * Build a JSON response that sets the Sanctum PAT as an httpOnly cookie.
     * The response body does NOT include the raw token — only meta info.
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
