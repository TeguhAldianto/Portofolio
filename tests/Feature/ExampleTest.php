<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_all_portfolio_pages_return_successful_response(): void
    {
        $routes = ['/', '/about', '/experience', '/skills', '/projects', '/certificates', '/publications', '/contact'];

        foreach ($routes as $route) {
            $this->get($route)->assertStatus(200);
        }
    }
}
