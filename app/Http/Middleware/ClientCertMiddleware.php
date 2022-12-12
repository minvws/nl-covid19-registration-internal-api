<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Class ClientCertMiddleware. This wil check for ANY client TLS certificate from the caller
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
    public function handle(Request $request, Closure $next, string ...$clients)
    {
        // HTTPS only
        if (!$request->secure()) {
            abort(403);
        }

        if (!config('cert.use_client_certs', true)) {
            return $next($request);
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

        foreach ($clients as $client) {
            if (! isset(config('cert.clients')[$client])) {
                continue;
            }

            if ($request->server('SSL_CLIENT_S_DN') === config('cert.clients')[$client]) {
                return $next($request);
            }
        }

        abort(401);
    }
}
