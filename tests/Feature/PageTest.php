<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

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
        $response = $this->get('/vaccine-batches');
        $response->assertStatus(403);
    }

    /**
     * A less basic test example.
     *
     * @return void
     */
    public function test404Frontpage()
    {
        $response = $this->withoutMiddleware()->get('/not-exists');
        $response->assertStatus(404);
    }
}
