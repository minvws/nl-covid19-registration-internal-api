<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Class ClientCertMiddleware
 *
 * @package App\Http\Middleware
 * @author annejan@noprotocol.nl
 */
class ClientCertMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!$request->secure()) {
            abort(403);
        }
        if ($request->server('SSL_CLIENT_S_DN') !== env('SSL_CLIENT_CERT')) {
            abort(401);
        }
        return $next($request);
    }
}
