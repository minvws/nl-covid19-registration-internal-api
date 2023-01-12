<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Middleware;

use App\Http\Middleware\ClientCertMiddleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class ClientCertMiddlewareTest extends TestCase
{
    public function testSecureEndpoint()
    {
        $nextMiddlewareCalled = false;

        $serverVars = [
            'HTTPS' => 'off',
        ];
        $request = Request::create('/foo/bar', 'GET', [], [], [], $serverVars);
        $next = function (Request $request) use (&$nextMiddlewareCalled) {
            $nextMiddlewareCalled = true;
        };

        try {
            $middleware = new ClientCertMiddleware();
            $middleware->handle($request, $next);
            $this->fail('should not get here');
        } catch (HttpException $e) {
            $this->assertFalse($nextMiddlewareCalled);
            $this->assertEquals(403, $e->getStatusCode());
        }
    }


    public function testConfigPresent()
    {
        $this->app['config']->set('cert.use_client_certs', false);

        $nextMiddlewareCalled = false;

        $serverVars = [
            'HTTPS' => 'on',
        ];
        $request = Request::create('/foo/bar', 'GET', [], [], [], $serverVars);
        $next = function (Request $request) use (&$nextMiddlewareCalled) {
            $nextMiddlewareCalled = true;
        };

        $middleware = new ClientCertMiddleware();
        $middleware->handle($request, $next);

        $this->assertTrue($nextMiddlewareCalled);
    }

    public function testNoServerVars()
    {
        $this->app['config']->set('cert.use_client_certs', true);

        $serverVars = [
            'HTTPS' => 'on',
        ];
        $request = Request::create('/foo/bar', 'GET', [], [], [], $serverVars);
        $next = function (Request $request) {
        };

        $this->expectExceptionMessage('Apache client cert check not passed');
        $middleware = new ClientCertMiddleware();
        $middleware->handle($request, $next);
    }

    public function testClientDidntVerify()
    {
        $this->app['config']->set('cert.use_client_certs', true);

        $serverVars = [
            'HTTPS' => 'on',
            'SSL_CLIENT_VERIFY' => 'FAILED',
        ];
        $request = Request::create('/foo/bar', 'GET', [], [], [], $serverVars);
        $next = function (Request $request) {
        };

        $this->expectExceptionMessage('Apache client cert check not passed');
        $middleware = new ClientCertMiddleware();
        $middleware->handle($request, $next);
    }

    public function testNoClientSucceeded()
    {
        $this->app['config']->set('cert.use_client_certs', true);
        $this->app['config']->set('cert.clients', ['foo' => 'CN=foo', 'bar' => 'CN=bar']);

        $nextMiddlewareCalled = false;

        $serverVars = [
            'HTTPS' => 'on',
            'SSL_CLIENT_VERIFY' => 'SUCCESS',
        ];
        $request = Request::create('/foo/bar', 'GET', [], [], [], $serverVars);
        $next = function (Request $request) use (&$nextMiddlewareCalled) {
            $nextMiddlewareCalled = true;
        };

        try {
            $middleware = new ClientCertMiddleware();
            $middleware->handle($request, $next);
            $this->fail('should not get here');
        } catch (HttpException $e) {
            $this->assertFalse($nextMiddlewareCalled);
            $this->assertEquals(401, $e->getStatusCode());
        }
    }

    public function dataprovider(): array
    {
        return [
            [ 'CN=foo', true ],
            [ 'CN=bar', true ],
            [ 'CN=baz', false ],     // Not in client list
            [ 'CN=notexist', false ],
            [ '', false ],
        ];
    }

    /**
     * @dataProvider dataprovider
     */
    public function testClients(string $dn, bool $shouldContinue)
    {
        $this->app['config']->set('cert.use_client_certs', true);
        $this->app['config']->set('cert.clients', ['foo' => 'CN=foo', 'bar' => 'CN=bar']);

        $serverVars = [
            'HTTPS' => 'on',
            'SSL_CLIENT_VERIFY' => 'SUCCESS',
            'SSL_CLIENT_S_DN' => $dn,
        ];
        $request = Request::create('/foo/bar', 'GET', [], [], [], $serverVars);
        $next = function (Request $request) {
        };

        try {
            $middleware = new ClientCertMiddleware();
            $middleware->handle($request, $next, 'foo', 'bar', 'baz');
            $continue = true;
        } catch (HttpException $e) {
            $continue = false;
        }

        $this->assertEquals($continue, $shouldContinue);
    }
}
