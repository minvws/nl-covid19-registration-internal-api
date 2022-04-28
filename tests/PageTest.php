<?php

declare(strict_types=1);

namespace Tests;

/**
 * Class PageTest
 *
 * @author brouwer@annejan.com
 */
class PageTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function test401Frontpage()
    {
        $this->get('/');
        $this->response->assertStatus(403);
    }

    /**
     * A less basic test example.
     *
     * @return void
     */
    public function test404Frontpage()
    {
        $this->withoutMiddleware()->get('/');
        $this->response->assertStatus(404);
    }
}
