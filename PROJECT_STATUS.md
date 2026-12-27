# TechSate website: project status

**Next Claude session: start here.** Then check `git log`.

## Done before the Laravel move (static HTML/CSS/JS)
Admin console upgrade, patches 1 to 5: shell and dashboard, sign-in, portfolio previews, site content manager,
Arabic/RTL and mobile/dark fixes. Details: `ADMIN_UPGRADE_PROCESS.md` and `docs/ADMIN_CONSOLE.md`.

## Laravel migration
Laravel 12 on PHP 8.2 (XAMPP). Reference project: github.com/huzaifa137/UgandanSheikhs.
Rules: keep the design and URLs as they are; one `.patch` per step or two; update this file in each patch.

- [x] 1. Laravel skeleton; assets, admin and API moved under `public/`
- [x] 2. Public site as Blade: `layouts/site`, `partials/header`, `partials/footer`, one view per page in `views/pages`
- [x] 3. Admin in Blade (`admin/layouts`, `admin/partials`, `admin/pages`); clean URLs everywhere, `.html` redirects. Assets in `public/admin-assets`
- [x] 4. Database (MySQL), `users` table, seeders for demo logins
- [x] 5. Real sign-in, sign-out, `auth` middleware on `/admin`
- [x] 6. Roles and permissions
- [x] 7. Contact and start-project forms saved as leads and messages (replaces `public/api`)
- [x] 8. Website content in the database: portfolio, FAQ, testimonials, clients, insights, services, careers
  - Services & solutions: names, introductions, card text and bullets are editable. Detail-page sections, page titles and menu labels stay in Blade.
- [x] 9. Business modules: clients, leads, projects, invoices, tickets
  - All in the database. Team members in projects and leads are still sample ids.
- [ ] 10. Media uploads, settings, activity log, tests, deployment
  - Done: media uploads (500 MB per file, `MEDIA_MAX_MB`). Files live in `public/uploads`, outside git: back them up on the server.
  - Done: real team accounts (`php artisan admin:user`), sign-in link in the footer, `docs/DEPLOYMENT.md`.
  - Still sample data in the browser: dashboard notifications, analytics, SEO page, job applicants. To do: deployment, password reset by email, PHP/Laravel upgrade.
  - Done: activity log, own profile and password. Company, notification and integration settings were demos and are removed until needed.

## Run locally (Windows, from the project folder)
    composer install
    copy .env.example .env
    php artisan key:generate
    (start MySQL in XAMPP and create a database named techsate)
    php artisan migrate --seed
    php artisan serve
Open http://127.0.0.1:8000 (admin: /admin/login).
Local demo login: huzaifa@techsate.com / ChangeMe!2026

## Notes
- The static Site content page was removed (it edited `.html` files). Step 8 rebuilds it on the database.
- Admin menu: edit `resources/views/admin/partials/sidebar.blade.php`.
- `/admin` needs a sign-in. Pages follow the role matrix (`config/console.php` sets the starting values).
- Demo accounts share a public password: never put them on a live server.
- Console records are still sample data in the browser until steps 7 to 9.
- Point the web server at `public/`, never the project root.
- PHP 8.2 and Laravel 12 are near the end of security support. Move to PHP 8.3+ and Laravel 13 before launch.
