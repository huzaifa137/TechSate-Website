<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnquiryTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private array $form = ['name' => 'Jane', 'email' => 'jane@example.com', 'message' => 'We need a system.'];

    public function test_enquiry_becomes_a_lead_and_a_message(): void
    {
        $this->postJson('/api/contact', $this->form)->assertOk()->assertJson(['ok' => true]);
        $this->assertSame([1, 1], [Lead::count(), Message::count()]);
    }

    public function test_bots_and_bad_input_store_nothing(): void
    {
        $this->postJson('/api/contact', $this->form + ['website' => 'spam'])->assertOk();
        $this->postJson('/api/contact', ['name' => 'x'])->assertStatus(422);
        $this->assertSame([0, 0], [Lead::count(), Message::count()]);
    }

    public function test_only_permitted_roles_change_leads(): void
    {
        $lead = Lead::create(['name' => 'Jane']);

        $this->actingAs(User::where('email', 'mariam@techsate.com')->first())
            ->patchJson('/admin/data/leads/'.$lead->id, ['stage' => 'won'])->assertForbidden();
        $this->get('/admin/dashboard')->assertDontSee($lead->id);

        $this->actingAs(User::where('email', 'huzaifa@techsate.com')->first())
            ->patchJson('/admin/data/leads/'.$lead->id, ['stage' => 'won'])->assertOk();
        $this->get('/admin/leads')->assertSee($lead->id);
        $this->assertSame('won', $lead->fresh()->stage);
    }
}
