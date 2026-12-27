<?php

namespace Tests\Feature;

use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function signIn(string $handle): void
    {
        $this->actingAs(User::where('email', $handle.'@techsate.com')->firstOrFail());
    }

    public function test_public_pages_read_the_database(): void
    {
        $this->get('/faq')->assertOk()->assertSee(Faq::first()->question);
        $this->get('/work')->assertOk()->assertSee('SMASA');
        CaseStudy::where('slug', 'smasa')->update(['published' => false]);
        $this->get('/work')->assertDontSee('work/smasa"', false);
    }

    public function test_editor_manages_content_and_others_cannot(): void
    {
        $faq = ['question' => 'A new question?', 'answer' => 'Yes.', 'position' => 1];
        $study = CaseStudy::first();

        $this->signIn('mariam');
        $this->post('/admin/faqs', $faq)->assertForbidden();
        $this->patchJson('/admin/data/portfolio/'.$study->id, ['published' => false])->assertForbidden();

        $this->signIn('huzaifa');
        $this->get('/admin/faqs')->assertOk();
        $this->post('/admin/faqs', $faq)->assertSessionHasNoErrors();
        $this->get('/faq')->assertSee('A new question?');
        $this->get('/admin/portfolio')->assertOk()->assertSee($study->id);
        $this->patchJson('/admin/data/portfolio/'.$study->id, ['published' => false])->assertOk();
        $this->patchJson('/admin/data/portfolio/'.$study->id, ['slug' => 'smasa'])->assertStatus(422);
    }
}
