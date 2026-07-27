<?php

namespace App\Http\Middleware;

use App\Traits\ApiResponseTrait;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    use ApiResponseTrait;

    /**
     * Usage in routes: ->middleware('role:admin') or ->middleware('role:admin,driver')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return $this->jsendError('Unauthenticated.', 401);
        }

        // $user->role is enum-cast, so compare against ->value
        if (! in_array($user->role->value, $roles, true)) {
            return $this->jsendError('You are not authorized to access this resource.', 403);
        }

        return $next($request);
    }
}
