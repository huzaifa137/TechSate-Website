<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_guests_are_sent_to_sign_in(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('name="_token"', false)->assertDontSee('@csrf');
    }

    public function test_active_user_can_sign_in_and_out(): void
    {
        $this->post('/admin/login', ['email' => 'aisha@techsate.com', 'password' => 'ChangeMe!2026'])
            ->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
        $this->get('/admin/dashboard')->assertOk()->assertSee('window.TS_AUTH', false);
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_wrong_password_and_suspended_account_are_refused(): void
    {
        foreach ([['aisha', 'nope'], ['joseph', 'ChangeMe!2026']] as [$who, $password]) {
            $this->post('/admin/login', ['email' => $who.'@techsate.com', 'password' => $password])
                ->assertSessionHasErrors('email');
            $this->assertGuest();
        }
    }
}
