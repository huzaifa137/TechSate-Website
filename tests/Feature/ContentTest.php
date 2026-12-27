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

    public function test_home_page_follows_the_database(): void
    {
        $this->get('/')->assertOk()->assertSee('data-name="SMASA"', false)->assertSee('clients/iteb.webp');
        CaseStudy::query()->update(['featured' => false, 'logo' => null]);
        \App\Models\Testimonial::query()->delete();
        $this->get('/')->assertOk()->assertDontSee('data-name="SMASA"', false)->assertDontSee('tm-grid');
    }

    public function test_articles_and_roles_are_managed_in_admin(): void
    {
        $article = ['title' => 'New post', 'slug' => 'new-post', 'category' => 'News', 'excerpt' => 'Short.', 'minutes' => 2,
            'body' => "## Heading\n\n<script>alert(1)</script>\n\nText."];

        $this->signIn('mariam');
        $this->post('/admin/articles', $article)->assertForbidden();

        $this->signIn('huzaifa');
        $this->get('/admin/insights')->assertOk();
        $this->get('/admin/careers')->assertOk();
        $this->post('/admin/articles', $article)->assertSessionHasNoErrors();
        $this->get('/insights/new-post')->assertNotFound(); // still a draft
        \App\Models\Article::where('slug', 'new-post')->update(['published_on' => '2020-01-01']);
        $this->get('/insights/new-post')->assertOk()->assertSee('<h2>Heading</h2>', false)->assertDontSee('alert(1)');

        $this->post('/admin/jobs', ['title' => 'Intern', 'summary' => 'Learn.', 'position' => 9, 'open' => 1])->assertSessionHasNoErrors();
        $this->get('/careers')->assertSee('Intern');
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

    public function test_testimonials_are_managed_by_permitted_roles(): void
    {
        $quote = ['quote' => 'Very good.', 'author' => 'Head Teacher', 'position' => 1];

        $this->signIn('mariam');
        $this->post('/admin/testimonials', $quote)->assertForbidden();

        $this->signIn('huzaifa');
        $this->get('/admin/testimonials')->assertOk();
        $this->post('/admin/testimonials', $quote)->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Very good.');
    }

    public function test_services_and_solutions_are_edited_in_admin(): void
    {
        foreach (\App\Models\Offering::all() as $o) {
            $this->get("/$o->kind/$o->slug")->assertOk()->assertSee($o->name);
        }

        $o = \App\Models\Offering::where('slug', 'cloud-support')->firstOrFail();
        $data = ['name' => 'Managed Hosting', 'summary' => 'S.', 'lead' => 'L.', 'points' => "One\nTwo", 'position' => 6];

        $this->signIn('mariam');
        $this->put('/admin/offerings/'.$o->id, $data)->assertForbidden();

        $this->signIn('huzaifa');
        $this->get('/admin/services')->assertOk();
        $this->put('/admin/offerings/'.$o->id, $data)->assertSessionHasNoErrors();
        $this->get('/services')->assertSee('Managed Hosting');
        $this->get('/services/cloud-support')->assertSee('Managed Hosting');
        $this->get('/services/nope')->assertNotFound();
    }

    public function test_clients_are_stored_and_guarded(): void
    {
        $this->signIn('mariam');
        $this->postJson('/admin/data/clients', ['name' => 'X'])->assertForbidden();
        $this->get('/admin/projects')->assertOk()->assertSee('SMASA')->assertDontSee('office@smasa.example');

        $this->signIn('huzaifa');
        $id = $this->postJson('/admin/data/clients', ['name' => 'Acme School'])->assertCreated()->json('id');
        $this->patchJson("/admin/data/clients/$id", ['status' => 'Active'])->assertOk();
        $this->patchJson('/admin/data/clients/c3', ['health' => 50])->assertOk();
        $this->get('/admin/clients')->assertOk()->assertSee('Acme School');
        $this->deleteJson("/admin/data/clients/$id")->assertNoContent();
    }

    public function test_projects_are_stored_and_budgets_guarded(): void
    {
        $this->signIn('huzaifa');
        $id = $this->postJson('/admin/data/projects', ['name' => 'New build', 'client' => 'c3', 'budget' => null, 'team' => [], 'stack' => []])->assertCreated()->json('id');
        $this->patchJson("/admin/data/projects/$id", ['progress' => 40, 'tasks' => [['t' => 'Design', 'done' => true]]])->assertOk()->assertJsonPath('tasks.0.t', 'Design');
        $this->get('/admin/projects')->assertOk()->assertSee('New build');

        $this->signIn('aisha');
        $this->deleteJson("/admin/data/projects/$id")->assertNoContent();

        \App\Models\User::where('email', 'mariam@techsate.com')->update(['role' => 'Support']);
        $this->signIn('mariam');
        $this->postJson('/admin/data/projects', ['name' => 'X'])->assertForbidden();
        $this->get('/admin/clients')->assertOk()->assertSee('SMASA School')->assertDontSee('64200000');
    }

    public function test_invoices_and_tickets_are_numbered_and_guarded(): void
    {
        $this->signIn('huzaifa');
        $invoice = ['id' => 'INV-2026-001', 'client' => 'c3', 'amount' => 500, 'status' => 'Draft', 'items' => [['d' => 'Work', 'q' => 1, 'p' => 500]]];
        $id = $this->postJson('/admin/data/invoices', $invoice)->assertCreated()->json('id');
        $this->assertStringEndsWith('-032', $id);
        $this->patchJson("/admin/data/invoices/$id", ['status' => 'Paid', 'paid' => 500])->assertOk()->assertJsonPath('items.0.d', 'Work');

        $line = ['from' => 'staff', 'text' => 'Looking.', 'at' => now()->toIso8601String()];
        $ticket = $this->postJson('/admin/data/tickets', ['subject' => 'Help', 'thread' => [$line]])->assertCreated()->json('id');
        $this->patchJson("/admin/data/tickets/$ticket", ['status' => 'Waiting on client'])->assertOk()->assertJsonPath('status', 'Waiting on client');
        $this->patchJson("/admin/data/tickets/$ticket", ['status' => 'Resolved'])->assertOk()->assertJsonPath('thread.0.text', 'Looking.');

        $this->signIn('mariam');
        $this->postJson('/admin/data/invoices', $invoice)->assertForbidden();
        $this->get('/admin/projects')->assertOk()->assertDontSee($id);
    }

    public function test_large_files_upload_in_pieces_and_unsafe_types_are_refused(): void
    {
        config(['media.dir' => 'uploads-test']);
        $this->signIn('huzaifa');
        $send = fn (string $name, int $offset, int $size) => $this->post('/admin/media/chunk', [
            'upload' => '11111111-1111-4111-8111-111111111111', 'name' => $name, 'size' => $size, 'offset' => $offset,
            'chunk' => \Illuminate\Http\UploadedFile::fake()->createWithContent('chunk', str_repeat('a', 1024 * 1024)),
        ], ['Accept' => 'application/json']);

        $send('shell.php', 0, 1048576)->assertStatus(422);
        $send('film.mp4', 0, 3145728)->assertOk();
        $send('film.mp4', 0, 3145728)->assertOk(); // a restart is fine
        $send('film.mp4', 2097152, 3145728)->assertStatus(409);
        $send('film.mp4', 1048576, 3145728)->assertOk();
        $send('film.mp4', 2097152, 3145728)->assertCreated();

        $file = \App\Models\Media::firstOrFail();
        $this->assertSame(3145728, filesize(public_path($file->path)));
        $this->get('/admin/media')->assertOk()->assertSee('film.mp4');
        $this->delete('/admin/media/'.$file->id)->assertNoContent();
        $this->assertFileDoesNotExist(public_path($file->path));
        \Illuminate\Support\Facades\File::deleteDirectory(public_path('uploads-test'));

        \App\Models\User::where('email', 'grace@techsate.com')->update(['status' => 'Active']);
        $this->signIn('grace');
        $send('a.png', 0, 1048576)->assertForbidden();
    }

    public function test_changes_are_logged_and_people_manage_their_own_password(): void
    {
        $this->assertSame(0, \App\Models\Activity::count()); // seeding is not logged

        $this->signIn('mariam');
        $this->get('/admin/settings')->assertOk();
        $new = ['password' => 'a-much-longer-secret', 'password_confirmation' => 'a-much-longer-secret'];
        $this->put('/admin/account/password', $new + ['current_password' => 'wrong'])->assertSessionHasErrors('current_password');
        $this->put('/admin/account/password', $new + ['current_password' => 'ChangeMe!2026'])->assertSessionHasNoErrors();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('a-much-longer-secret', auth()->user()->fresh()->password));
        $this->put('/admin/account', ['name' => 'Mariam N', 'email' => 'new@techsate.com'])->assertSessionHasErrors('current_password');
        $this->get('/admin/activity')->assertForbidden();

        $this->signIn('huzaifa');
        $this->postJson('/admin/data/clients', ['name' => 'Logged School'])->assertCreated();
        $this->get('/admin/activity')->assertOk()->assertSee('Created client')->assertSee('Logged School')->assertSee('Changed password');
    }

    public function test_staff_accounts_can_be_added_and_the_site_links_to_sign_in(): void
    {
        $this->get('/')->assertSee('Staff sign in');
        $new = ['name' => 'Real Person', 'email' => 'real@techsate.com', 'role' => 'Developer', 'password' => 'long-enough-secret'];

        $this->signIn('aisha');
        $this->post('/admin/users', $new)->assertForbidden();

        $this->signIn('huzaifa');
        $this->post('/admin/users', $new)->assertSessionHasNoErrors();
        $this->get('/admin/team')->assertOk()->assertSee('Real Person');
        $this->get('/admin/projects')->assertSee('Real Person');
        $this->get('/')->assertSee('Admin dashboard');

        $this->artisan('admin:user', ['email' => 'boss@techsate.com'])
            ->expectsQuestion('Password (12 characters or more)', 'another-long-secret')
            ->expectsQuestion('Repeat it', 'another-long-secret')->assertSuccessful();
        $this->assertDatabaseHas('users', ['email' => 'boss@techsate.com', 'role' => 'Super Admin', 'status' => 'Active']);
    }

    public function test_password_can_be_reset_by_email(): void
    {
        \Illuminate\Support\Facades\Notification::fake();
        $user = User::where('email', 'huzaifa@techsate.com')->firstOrFail();

        $this->get('/admin/forgot-password')->assertOk();
        $this->post('/admin/forgot-password', ['email' => 'nobody@techsate.com'])->assertSessionHas('saved');
        $this->post('/admin/forgot-password', ['email' => $user->email])->assertSessionHas('saved');

        $token = null;
        \Illuminate\Support\Facades\Notification::assertSentTo($user, \Illuminate\Auth\Notifications\ResetPassword::class, function ($n) use (&$token) {
            $token = $n->token;

            return true;
        });
        $this->get('/admin/reset-password/'.$token)->assertOk();
        $this->post('/admin/reset-password', ['token' => $token, 'email' => $user->email, 'password' => 'brand-new-secret-1', 'password_confirmation' => 'brand-new-secret-1'])
            ->assertRedirect('/admin/login');
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('brand-new-secret-1', $user->fresh()->password));
    }
}
