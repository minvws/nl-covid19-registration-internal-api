<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Class DeprecatedEndpoint. Just logs the fact that this route is called
 */
class DeprecatedEndpoint
{
    /**
     * Log deprecation
     *
     * @param  Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        Log::warning("Route " . $request->getRequestUri() . " is deprecated and should not be used anymore");

        return $next($request);
    }
}
