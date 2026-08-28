<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * The application boots and its root route answers.
     *
     * `/` redirects to `/login` for an anonymous visitor — that is the application's
     * actual behaviour, and asserting 200 here (as the Laravel skeleton's default test
     * did) failed against this project from the day the login screen was added.
     */
    public function test_the_root_route_sends_an_anonymous_visitor_to_the_login_screen(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_the_health_check_endpoint_answers(): void
    {
        $this->get('/up')->assertOk();
    }
}
