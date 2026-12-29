<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Auth;

use App\Application\Auth\Services\GoogleIdTokenVerifier;
use App\Application\Auth\Services\RecaptchaVerifier;
use App\Infrastructure\Auth\AuthUser;
use App\Presentation\Http\Requests\Auth\GoogleLoginRequest;
use App\Presentation\Http\Requests\Auth\LoginRequest;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** Login SPA: Sanctum + cookie sesi httpOnly. Tidak ada token di response. */
final class AuthController
{
    private const NOT_A_FRONTEND = 'This request did not come from a registered frontend domain.';

    public function login(LoginRequest $request, RecaptchaVerifier $recaptcha): JsonResponse
    {
        // Sesi hanya ada untuk domain di SANCTUM_STATEFUL_DOMAINS.
        if (! $request->hasSession()) {
            return ApiResponse::error(self::NOT_A_FRONTEND, 400);
        }

        $recaptcha->verify($request->input('recaptcha_token'), 'login', $request->ip());

        if (! $this->guard()->attempt($request->only('email', 'password'))) {
            return ApiResponse::error('Invalid email or password.', 401);
        }

        $request->session()->regenerate(); // cegah session fixation

        return ApiResponse::success(message: 'Login successful.');
    }

    public function google(GoogleLoginRequest $request, RecaptchaVerifier $recaptcha, GoogleIdTokenVerifier $google): JsonResponse
    {
        if (! $request->hasSession()) {
            return ApiResponse::error(self::NOT_A_FRONTEND, 400);
        }

        $recaptcha->verify($request->input('recaptcha_token'), 'login_google', $request->ip());

        $user = $this->resolveGoogleUser($google->verify((string) $request->input('id_token')));

        if ($user === null) {
            return ApiResponse::error('This Google account is not registered.', 403);
        }

        $this->guard()->login($user);
        $request->session()->regenerate();

        return ApiResponse::success(message: 'Login successful.');
    }

    public function logout(Request $request): JsonResponse
    {
        if ($request->hasSession()) {
            $this->guard()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return ApiResponse::success(message: 'Logged out.');
    }

    public function me(Request $request): JsonResponse
    {
        /** @var AuthUser $user */
        $user = $request->user();

        return ApiResponse::success([
            'id' => $user->getKey(),
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar,
            'roles' => $user->getRoleNames()->sort()->values()->all(),
            'permissions' => $user->hasRole('admin', 'web')
                ? ['*']
                : $user->getAllPermissions()->pluck('name')->sort()->values()->all(),
        ]);
    }

    /** @param array{sub: string, email: string, name: string, avatar: ?string, authoritative: bool} $identity */
    private function resolveGoogleUser(array $identity): ?AuthUser
    {
        $user = AuthUser::query()->where('google_sub', $identity['sub'])->first();

        if ($user !== null) {
            return $user;
        }

        $byEmail = AuthUser::query()->whereRaw('LOWER(email) = ?', [$identity['email']])->first();

        if ($byEmail !== null) {
            // Tautkan otomatis hanya bila Google memang berwenang atas domain email itu
            // (Gmail / Workspace), email akun ini sudah terverifikasi (cegah pembajakan
            // lewat pendaftaran lebih dulu), dan belum tertaut ke akun Google lain.
            if (! $identity['authoritative'] || $byEmail->email_verified_at === null || $byEmail->google_sub !== null) {
                return null;
            }

            $byEmail->forceFill([
                'google_sub' => $identity['sub'],
                'avatar' => $byEmail->avatar ?? $identity['avatar'],
            ])->save();

            return $byEmail;
        }

        if (! config('ddd.google.auto_register')) {
            return null;
        }

        return AuthUser::query()->forceCreate([
            'name' => $identity['name'] !== '' ? $identity['name'] : $identity['email'],
            'email' => $identity['email'],
            'google_sub' => $identity['sub'],
            'avatar' => $identity['avatar'],
            'password' => Hash::make(Str::random(40)),
            'email_verified_at' => now(),
        ]);
    }

    private function guard(): StatefulGuard
    {
        /** @var StatefulGuard $guard */
        $guard = Auth::guard('ddd');

        return $guard;
    }
}
