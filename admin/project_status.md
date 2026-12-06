# TechSate Admin Console — Project Status

> **Read this first.** Any Claude session (or developer) picking this up should start here.
> Last updated: 06 Dec 2026 · Session 1 (admin UI complete, backend not started)

## 1. Goal
Build a professional, comprehensive **admin side** for the TechSate corporate website, in the same stack and visual language as the public site (plain HTML, CSS, vanilla JS, no build step). It lives in `/admin/` and must feel like a natural sibling of `index.html`: same navy/blue/cyan tokens, Plus Jakarta Sans + Inter, same SVG icon sprite.

It covers the real operating needs of a software company that serves institutions in Uganda: sales pipeline, clients, project delivery, billing, support, plus management of the public website content (portfolio, insights, services, careers, SEO, media), the team, roles and settings.

## 2. Architecture (how it works)
| Piece | File | Purpose |
|---|---|---|
| Design system | `admin/assets/css/admin.css` | Tokens, shell, components, dark theme, responsive, print |
| Icons | `admin/assets/js/sprite.js` | Injects the public-site icon sprite + admin extras (88 icons). Use `TS.ic('name')` |
| Data layer | `admin/assets/js/data.js` | Seed data + `TS.db.col(name)` store (`all/get/add/update/remove`) backed by **localStorage** |
| Runtime | `admin/assets/js/admin.js` | Shell/sidebar/topbar, auth guard, command palette (Ctrl+K), modal/drawer, toast, confirm, forms, sortable+paginated `TS.table`, SVG charts (`TS.chart.area/bars/donut`, `TS.spark`), CSV export, kanban drag helper `TS.dnd` |
| Pages | `admin/*.html` | Each page is `<div id="view">…</div>` + an inline page script. The shell (sidebar/topbar) is injected by `admin.js`, so **navigation lives in one place: the `NAV` array in `admin.js`** |

Conventions
- Every page: `<body data-page="<nav key>" data-title="Title">`, then `<div id="view">`, then the 3 scripts in order (`data.js`, `sprite.js`, `admin.js`), then the page script.
- Deep links: `?new=1` opens the create modal, `?open=<id>` opens the detail drawer (the command palette and dashboard use these).
- Sample data only. Seed lives in `data.js`; `TS.db.reset()` restores it. Bump `VERSION` in `data.js` to force every browser to reseed.
- Money is UGX (`TS.money` compact, `TS.moneyFull` full). Dates via `TS.date`, relative via `TS.ago`.
- All user text goes through `TS.esc()` before being put in HTML.

## 3. Pages (status)
| # | Page | File | State |
|---|---|---|---|
| 1 | Sign in | `login.html` | ✅ Done (demo auth) |
| 2 | Dashboard | `index.html` | ✅ Done |
| 3 | Leads (board + table + drawer + convert to client/project) | `leads.html` | ✅ Done |
| 4 | Clients | `clients.html` | ✅ Done |
| 5 | Invoices (create, view/print, mark paid, reminders) | `invoices.html` | ✅ Done |
| 6 | Projects (cards/table/timeline, tasks, progress) | `projects.html` | ✅ Done |
| 7 | Support tickets | `tickets.html` | ✅ Done |
| 8 | Inbox | `messages.html` | ✅ Done |
| 9 | Analytics | `analytics.html` | ✅ Done |
| 10 | Portfolio manager | `portfolio.html` | ✅ Done |
| 11 | Insights (articles) | `insights.html` | ✅ Done |
| 12 | Services & solutions | `services.html` | ✅ Done |
| 13 | Careers + applicants | `careers.html` | ✅ Done |
| 14 | Pages & SEO | `seo.html` | ✅ Done |
| 15 | Media library | `media.html` | ✅ Done |
| 16 | Team | `team.html` | ✅ Done |
| 17 | Users & roles (permission matrix) | `roles.html` | ✅ Done |
| 18 | Activity log | `activity.html` | ✅ Done |
| 19 | Settings (profile, company, security, notifications, integrations) | `settings.html` | ✅ Done |

## 4. Next steps
1. **All 19 UI pages are built and QA'd** (17 pages × desktop/tablet/mobile/dark: no console errors, no horizontal overflow, nav links all resolve). Start the next phase below.
2. Optional polish: empty/loading skeleton states, keyboard shortcuts help, print stylesheet for reports, i18n.
3. Backend wiring (separate phase): replace the `Col` class in `data.js` with `fetch()` calls to a Laravel API (`/api/admin/{collection}`), and replace `TS.login` with real session/Sanctum auth. Keep page code untouched.
4. Connect the public forms (`contact.html`, `start-project.html`) to create **leads** and **messages** through the API (today they open `mailto:`).
5. Permission-aware UI: hide nav items / actions by role using the matrix on `roles.html`; enforce on the server.
6. Real file uploads for the media library and portfolio images; rich-text editor upgrade for articles.

## 5. Known limitations / do-not-forget
- **Auth is an OPEN demo.** `TS.login` accepts any email + password (known team emails sign in as that person, anything else as Super Admin). Set `TS.OPEN_LOGIN=false` to require password `techsate`. **Replace with real auth before deploying.** Admin pages are `noindex`, but static files are public, so deploy `/admin` behind server auth.
- Data is per-browser (localStorage). Nothing is shared between users until the API exists.
- Seed names for leads/invoices/tickets are fictional; client names mirror the real portfolio.
- Fonts load from Google Fonts like the public site.

## 6. QA checklist (Session 1 results)
- [x] Every sidebar link resolves; active state correct
- [x] Each page has no console errors at 1440 / 1024 / 390 px (Playwright sweep)
- [x] Dark mode checked on dashboard and ticket drawer; all pages load without errors in dark
- [x] Create flow persists after reload (verified on leads); login, palette, invoice view, settings tabs verified
- [ ] Manual visual pass on a real phone and on Safari (not done)
- [ ] Accessibility audit with a screen reader (not done)

## 7. Run it locally
```
cd TechSate-Website
python -m http.server 8000
# open http://localhost:8000/admin/login.html
# demo login: any email and password
```
Reset sample data any time: Settings → Data & backups → Reset, or bump `VERSION` in `data.js`.

## 8. Hand-off notes for the next Claude session
- Do not restructure the shell: add pages by creating `admin/<name>.html` (copy a small one such as `activity.html`), then add one line to `NAV` in `admin.js`.
- Reuse `TS.table`, `TS.modal({drawer:1})`, `TS.form/TS.read/TS.valid`, `TS.statCard`, `TS.chart.*` instead of writing new UI code.
- Test with Playwright (Python) against `python -m http.server`; set `sessionStorage['tsa:session']={"id":"u1"}` to skip login.
- Backend phase suggestion: Laravel 11 + Sanctum, one `AdminApiController` per collection mirroring the `TS.db.col` method names, policies generated from the permission matrix.

## 9. Troubleshooting
- Seeing `/offline-pages` or stale pages/images on `127.0.0.1:8000`? Another project left a **service worker** on that address:port. `admin.js` and `main.js` now unregister workers on localhost automatically (one reload). Manual fix: DevTools → Application → Service Workers → Unregister, and Storage → Clear site data. Or use a different port, e.g. `python -m http.server 8080`.
