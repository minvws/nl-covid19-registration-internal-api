<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Middleware;

use App\Http\Middleware\DeprecatedEndpoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class DeprecatedEndpointTest extends TestCase
{
    public function testDeprecatedEndpoint()
    {
        $request = Request::create('/foo/bar');
        $next = function (Request $request) {
        };

        Log::shouldReceive()->warning('Route /foo/bar is deprecated and should not be used anymore');

        $middleware = new DeprecatedEndpoint();
        $middleware->handle($request, $next);
        $this->assertTrue(true);
    }
}
