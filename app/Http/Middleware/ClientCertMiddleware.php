<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Class ClientCertMiddleware. This wil check for a client TLS certificate from the caller and see
 * if it mathes the correct client common name. This ensures authentication between this API and
 * clients.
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
    public function handle(Request $request, Closure $next)
    {
        // HTTPS only
        if (!$request->secure()) {
            abort(403);
        }

        // Make sure client SSL cert verification succeeded
        $verified = $request->server('SSL_CLIENT_VERIFY');
        if (!is_string($verified)) {
            $verified = "FAILURE";
        }
        if ($verified !== 'SUCCESS') {
            $msg = __('Apache client cert check not passed');
            if (!is_string($msg)) {
                $msg = "";
            }
            abort(412, $msg);
        }

        // Make sure we got a correct name in the certificate
        if ($request->server('SSL_CLIENT_S_DN') !== env('H5_CLIENT_CN')) {
            abort(401);
        }
        return $next($request);
    }
}
