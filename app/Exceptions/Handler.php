<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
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
        // Specific message: "User not found." (when caused by model binding)
        // Fallback: generic "endpoint doesn't exist" message
        $this->renderable(function (NotFoundHttpException $e, $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                $previous = $e->getPrevious();
                $message  = $previous instanceof ModelNotFoundException
                    ? class_basename($previous->getModel()) . ' not found.'
                    : 'Resource not found or endpoint does not exist.';

                return response()->json(['status' => 'error', 'message' => $message], 404);
            }
        });

        // 405 - Wrong HTTP verb
        // No meaningful "specific" version possible here — always fixed.
        $this->renderable(function (MethodNotAllowedHttpException $e, $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'This HTTP method is not allowed for this endpoint.'
                ], 405);
            }
        });

        // 422 - Validation failures
        // Always specific: $e->errors() is whatever the Form Request or
        // ValidationException::withMessages([...]) call defined at the throw site.
        $this->renderable(function (ValidationException $e, $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return response()->json(['status' => 'fail', 'data' => $e->errors()], 422);
            }
        });

        // 403 - Authorization failures
        // Specific message if the Gate/Policy/manual throw provided one; else fixed fallback.
        $this->renderable(function (AuthorizationException $e, $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $e->getMessage() ?: 'You are not authorized to perform this action.'
                ], 403);
            }
        });

        // Catch-all - anything else unhandled (500)
        // Specific message ONLY when APP_DEBUG is true (so nothing sensitive leaks in production).
        // Must exclude AuthenticationException so unauthenticated() below still gets a chance to run.
        $this->renderable(function (Throwable $e, $request) {
            if ($e instanceof AuthenticationException) {
                return null;
            }

            if ($request->is('api/*') || $request->wantsJson()) {
                $message = config('app.debug')
                    ? $e->getMessage()
                    : 'Something went wrong. Please try again later.';

                return response()->json(['status' => 'error', 'message' => $message], 500);
            }
        });
    }

    /**
     * 401 - Unauthenticated
     * Specific message if the exception itself was thrown with one (rare, but possible
     * if you ever manually throw AuthenticationException with custom wording somewhere);
     * otherwise the standard fixed message.
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->is('api/*') || $request->expectsJson()) {
            $message = $request->bearerToken()
                ? 'Invalid or expired token. Please log in again.'
                : 'Unauthenticated. Please log in to access this resource.';

            return response()->json(['status' => 'error', 'message' => $message], 401);
        }

        return parent::unauthenticated($request, $exception);
    }
}
