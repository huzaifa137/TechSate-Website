# TechSate Technologies — Website v3

34 static pages (HTML/CSS/JS). No build tools. Open `index.html` or run `python -m http.server 8000`.

## Before launch
1. Email: search & replace `hello@techsate.com` with your real address (all pages + `assets/js/main.js` reads it from `data-email`).
2. Phone/WhatsApp/address: set site-wide (topbar, footer, contact, about, floating WhatsApp button in `assets/js/main.js`). Change numbers by search & replace.
2b. Placeholders: team names, testimonials and client logos carry a visible DRAFT badge (`class="draft"`). Replace with real content, then remove the class.
3. Domain: replace `https://www.techsate.com` in `sitemap.xml`, `robots.txt` and the homepage JSON-LD.
4. Product screenshots for UMSC Sharia Directorate, Ugandan Sheikhs, SMASA, Al-Hilal Online Academy, ITEB, KAMSSA, WAKATA, Lease Ventures and SOZO Property Consultants and SafeMom Uganda are self-hosted in `assets/img/projects/`. Editorial illustrations (about, careers, process, insights) are self-hosted in `assets/img/editorial/`, so no images are hot-linked from third-party sites.
5. Review case-study wording for accuracy against each real project, and the stats on the home/about pages.
6. Forms: set up `api/contact.php` (see `docs/CONTACT-FORM-SETUP.md`). Until then they fall back to opening the visitor's email app.
7. Have Privacy/Terms reviewed by your legal adviser.

## Structure
index, about, services (+6), solutions (+5), work (+10 case studies), process, technology, security, insights (+3), careers, contact, start-project (brief wizard), faq, privacy, terms, 404.

## Admin console
A full back-office UI lives in `/admin/` (19 pages: dashboard, leads, clients, invoices, projects, tickets, inbox, analytics, portfolio, insights, services, careers, SEO, media, team, roles, activity, settings). Open `admin/login.html` (demo: huzaifa@techsate.com / techsate). It runs on sample data in localStorage until the API exists. See `admin/project_status.md` for architecture, status and next steps. Protect `/admin` with real authentication before deploying.

To run it, open admin/login.html from a local server (python -m http.server 8000) and sign in with huzaifa@techsate.com / techsate. The login is a demo only.
## v3 additions
- Working contact form endpoint (`api/`), Laravel/Formspree options in `docs/CONTACT-FORM-SETUP.md`.
- Dark mode toggle, Arabic (RTL) language switch (`assets/js/i18n.js`: covers navigation, footer, homepage, contact form and project brief).
- `demos.html` guided platform tours, `capability-statement.html` + PDF (`assets/docs/`).
- Accessibility/SEO polish (skip link, focus styles, canonical + Open Graph, breadcrumb data).
- Case studies contain a commented `OUTCOMES BLOCK` ready for real results.
- `python tools/localize-images.py` self-hosts any remaining Unsplash photos as WebP.

## Laravel
The site now runs on Laravel. See `PROJECT_STATUS.md` for setup and progress.
