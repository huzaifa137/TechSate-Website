> The project is moving to Laravel: read `PROJECT_STATUS.md` first.

# Admin upgrade: process and handover

**Next Claude session: read this, then `admin/project_status.md` (architecture and conventions).**

## Goal
Bring `/admin` to the same feel, modernity and completeness as the public site. Plain HTML/CSS/JS, no build step.

## Workflow (every change)
1. Clone the latest `main`; never assume earlier patches were applied, check `git log`.
2. Make one focused change and test it.
3. Update this file (tick the item, add a log line) inside the same patch.
4. Deliver one `techsate-<topic>.patch` plus the commands below.

## Apply a patch (Windows, from the repo folder, patch file placed there)
```
git pull
git apply --check NAME.patch
git apply NAME.patch
del NAME.patch
git add -A
git commit -m "NAME Implemented"
git push
```
In Git Bash or PowerShell, `rm NAME.patch` also works.

## Plan
- [x] 1. Shell polish (pill buttons, card radius), dashboard hero, platform screenshots, theme shared with public site
- [x] 2. Sign-in page: platform previews, theme toggle, working "Keep me signed in" (30 days)
- [x] 3. Portfolio manager: desktop/mobile preview, empty-list crash fixed, no placeholder screenshot on new entries
- [x] 4. Site content manager (`admin/content.html`): FAQ, testimonials, client logos, demo steps. Reads the public pages; downloads the edited page. Sectors are covered by Services & solutions (check that it matches the public pages)
- [x] 5. Arabic / RTL switch: layout, navigation and main labels (dictionary `AR` in `admin.js`; page body text is still English)
- [x] 6. Mobile (390px) and dark pass in English and Arabic: no overflow or script errors; dark-mode warnings fixed. Only the dashboard was checked by eye
- [ ] 7. Real backend and sign-in (the current login accepts any email and password)

## Log
- Patch 1, `techsate-admin-v2-dashboard.patch`: item 1.
- Patch 2, `techsate-admin-signin.patch`: item 2. Next: item 3.
- Patch 3, `techsate-admin-portfolio.patch`: item 3. Next: item 4.
- Patch 4, `techsate-admin-content.patch`: item 4. Next: items 5 and 6.
- Arabic text in `assets/js/i18n.js` is separate: edited wording may need its translation updated.
- Patch 5, `techsate-admin-arabic-mobile.patch`: items 5 and 6. Next: item 7 (backend), and translating the remaining Arabic text.
