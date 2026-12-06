# Making the contact form deliver to your inbox

The site's forms (Contact page, Start-a-project wizard, footer newsletter) POST JSON to `api/contact.php`.
If that endpoint is unreachable (or the site is opened from disk) the form falls back to opening the visitor's email app, so nothing is ever lost.

## Option A — Plain PHP hosting (cPanel / shared hosting) — recommended
1. Upload the whole site, including the `api/` folder.
2. Edit `api/config.php`: set `to`, `from` (an address on your domain) and `allowed_origins` (your https domain).
3. Make sure `api/storage/` is writable by PHP (chmod 750/755). It holds the rate-limit files and `enquiries.jsonl`; `.htaccess` blocks web access to it.
4. Test: submit the contact form. If mail does not arrive, check your host's `mail()` settings or use SMTP (below).

## Option B — Laravel (you already use it)
Create the route and controller, then change the endpoint in `assets/js/main.js` (`API_PATH`) to `/api/contact`.

```php
// routes/api.php
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,60');

// app/Http/Controllers/ContactController.php
public function store(Request $r)
{
    if ($r->filled('website')) return response()->json(['ok' => true]);   // honeypot
    $d = $r->validate([
        'name' => 'required|string|max:120', 'email' => 'required|email|max:160',
        'organisation' => 'nullable|string|max:160', 'project' => 'nullable|string|max:160',
        'message' => 'required|string|max:6000',
    ]);
    Mail::to(config('mail.contact_to'))->send(new ContactEnquiry($d));
    return response()->json(['ok' => true]);
}
```
Add `CONTACT_TO=hello@yourdomain.com` to `.env`, create a `ContactEnquiry` Mailable, and configure SMTP in `.env` (Mailgun, SES, Gmail SMTP, etc.).

## Option C — Form service (no backend)
Create a form at Formspree / Web3Forms / Getform and set `API_PATH` in `assets/js/main.js` to the URL they give you.
The payload keys are: name, email, organisation, project, subject, message.

## Using SMTP with the PHP endpoint
Install PHPMailer (`composer require phpmailer/phpmailer`) and replace the `mail()` call in `api/contact.php` with an SMTP send. Most hosts deliver far more reliably this way.
