<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_sends_guests_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_login_page_renders(): void
    {
        $this->get('/login')->assertOk();
    }

    /**
     * HR, payroll and finance pages must never be open to guests.
     * Several of these routes are defined outside an auth group, so this
     * guards the RequireLogin middleware.
     */
    public function test_private_pages_redirect_guests_to_login(): void
    {
        foreach ([
            '/employees/oes',
            '/expenses/departments',
            '/invoices/departments',
            '/purchase-orders/departments',
            '/salesman-tasks',
            '/users/ot',
            '/leave-dashboard',
            '/verify',
        ] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
    }

    public function test_private_json_endpoints_return_401_for_guests(): void
    {
        $this->getJson('/get-employee/1')->assertUnauthorized();
    }
}
