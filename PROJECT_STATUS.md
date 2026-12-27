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
- [ ] 4. Database (MySQL), `users` table, seeders for demo logins
- [ ] 5. Real sign-in, sign-out, `auth` middleware on `/admin`
- [ ] 6. Roles and permissions
- [ ] 7. Contact and start-project forms saved as leads and messages (replaces `public/api`)
- [ ] 8. Website content in the database: portfolio, FAQ, testimonials, clients, insights, services, careers
- [ ] 9. Business modules: clients, leads, projects, invoices, tickets
- [ ] 10. Media uploads, settings, activity log, tests, deployment

## Run locally (Windows, from the project folder)
    composer install
    copy .env.example .env
    php artisan key:generate
    php artisan serve
Open http://127.0.0.1:8000 (admin: /admin/login, still the demo sign-in).

## Notes
- The static Site content page was removed (it edited `.html` files). Step 8 rebuilds it on the database.
- Admin menu: edit `resources/views/admin/partials/sidebar.blade.php`.
- `/admin` is still open demo access until step 5. Do not deploy publicly before then.
- Point the web server at `public/`, never the project root.
- PHP 8.2 and Laravel 12 are near the end of security support. Move to PHP 8.3+ and Laravel 13 before launch.
