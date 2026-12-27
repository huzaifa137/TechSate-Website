<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function member(string $handle): User
    {
        return User::where('email', $handle.'@techsate.com')->firstOrFail();
    }

    public function test_pages_follow_the_role(): void
    {
        $this->actingAs($this->member('mariam'));
        $this->get('/admin/dashboard')->assertOk()->assertDontSee('data-nav="invoices"', false);
        $this->get('/admin/projects')->assertOk();
        $this->get('/admin/invoices')->assertForbidden();
    }

    public function test_only_super_admin_changes_access(): void
    {
        $mariam = $this->member('mariam');
        $change = ['role' => 'Finance', 'status' => 'Active'];

        $this->actingAs($this->member('aisha'))->get('/admin/roles')->assertOk();
        $this->put('/admin/users/'.$mariam->id, $change)->assertForbidden();
        $this->put('/admin/permissions', [])->assertForbidden();

        $this->actingAs($this->member('huzaifa'))->get('/admin/roles')->assertOk();
        $this->put('/admin/users/'.$mariam->id, $change)->assertSessionHasNoErrors();
        $this->assertTrue($mariam->fresh()->canOpen('invoices'));
        $this->put('/admin/permissions', ['perms' => ['Finance' => ['Media']]]);
        $this->assertFalse($mariam->fresh()->canOpen('invoices'));
    }

    public function test_suspended_user_is_signed_out(): void
    {
        $user = $this->member('mariam');
        $user->update(['status' => 'Suspended']);

        $this->actingAs($user)->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->assertGuest();
    }
}
