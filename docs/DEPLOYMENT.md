# Going live

1. PHP 8.3 or newer. Upgrade Laravel before launch (see PROJECT_STATUS.md).
2. Point the domain at `public/`, never the project root, and switch on HTTPS.
3. In `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain`, `SESSION_SECURE_COOKIE=true`,
   the database details, and real `MAIL_*` values plus `ENQUIRY_EMAIL` (the default mailer only writes to the log).
4. `composer install --no-dev --optimize-autoloader`, `php artisan key:generate` (first time only),
   `php artisan migrate --force`. Do not run `--seed`: the demo accounts are for local use.
5. `php artisan admin:user you@your-domain --name="Your Name"`
6. `php artisan config:cache` and `php artisan view:cache`. Do not run `route:cache` (routes use closures that have not been checked with it).
7. `storage/`, `bootstrap/cache/` and `public/uploads/` must be writable. Back up the database and `public/uploads/`.
