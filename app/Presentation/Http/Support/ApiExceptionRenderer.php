<?php

declare(strict_types=1);

namespace App\Presentation\Http\Support;

use App\Domain\Shared\Exceptions\BusinessException;
use App\Domain\Shared\Exceptions\ConflictException;
use App\Domain\Shared\Exceptions\EntityNotFoundException;
use App\Domain\Shared\Exceptions\ServiceUnavailableException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

/**
 * Menerjemahkan exception menjadi respons API, hanya untuk URL di bawah prefix
 * API ini. Error 500 tidak disentuh: Laravel menyembunyikan detailnya sendiri
 * saat APP_DEBUG=false.
 */
final class ApiExceptionRenderer
{
    private const MESSAGES = [
        403 => 'This action is unauthorized.',
        404 => 'Resource not found.',
        405 => 'Method not allowed.',
        429 => 'Too many requests. Please try again later.',
    ];

    public static function register(Application $app): void
    {
        $handler = $app->make(ExceptionHandler::class);

        if (! method_exists($handler, 'renderable')) {
            return;
        }

        $handler->renderable(function (BusinessException $e, Request $request) {
            if (! self::handles($request)) {
                return null;
            }

            return ApiResponse::error($e->getMessage(), match (true) {
                $e instanceof EntityNotFoundException => 404,
                $e instanceof ConflictException => 409,
                $e instanceof ServiceUnavailableException => 503,
                default => 422,
            });
        });

        $handler->renderable(function (AuthenticationException $e, Request $request) {
            return self::handles($request)
                ? ApiResponse::error('Unauthenticated.', 401)
                : null;
        });

        $handler->renderable(function (ValidationException $e, Request $request) {
            return self::handles($request)
                ? ApiResponse::error($e->getMessage(), $e->status, $e->errors())
                : null;
        });

        // 403, 404 (termasuk model tidak ditemukan), 405, 429, dst.
        $handler->renderable(function (Throwable $e, Request $request) {
            if (! $e instanceof HttpExceptionInterface || ! self::handles($request)) {
                return null;
            }

            $status = $e->getStatusCode();

            return ApiResponse::error(
                self::MESSAGES[$status] ?? ($e->getMessage() ?: 'Request failed.'),
                $status,
                headers: $e->getHeaders(),
            );
        });
    }

    private static function handles(Request $request): bool
    {
        $prefix = trim((string) config('ddd.route_prefix', 'api/v1'), '/');

        return $prefix === '' ? $request->expectsJson() : $request->is($prefix.'/*');
    }
}
