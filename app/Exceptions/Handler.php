<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // 404 - Route/model not found
        $this->renderable(function (NotFoundHttpException $e, $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Resource not found or endpoint does not exist.'
                ], 404);
            }
        });

        // 405 - Wrong HTTP verb on a valid route
        $this->renderable(function (MethodNotAllowedHttpException $e, $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'This HTTP method is not allowed for this endpoint.'
                ], 405);
            }
        });

        // 422 - Validation failures
        $this->renderable(function (ValidationException $e, $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return response()->json([
                    'status' => 'fail',
                    'data'   => $e->errors()
                ], 422);
            }
        });

        // 403 - Authorization failures (Gates/Policies)
        $this->renderable(function (AuthorizationException $e, $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $e->getMessage() ?: 'You are not authorized to perform this action.'
                ], 403);
            }
        });

        // Catch-all - anything else unhandled (500)
        $this->renderable(function (Throwable $e, $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => config('app.debug') ? $e->getMessage() : 'Something went wrong. Please try again later.',
                ], 500);
            }
        });
    }

    /**
     * Override default redirect-to-login behavior for unauthenticated API requests.
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthenticated. Please log in to access this resource.'
            ], 401);
        }

        return parent::unauthenticated($request, $exception);
    }
}
