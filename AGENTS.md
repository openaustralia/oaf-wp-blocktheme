# AGENTS.md

This file provides guidance to AI coding agents (Claude Code, GitHub Copilot, and others) when working with code in this repository. `CLAUDE.md` and `.github/copilot-instructions.md` point here so the guidance lives in one place.

## What this is

A WordPress Full-Site-Editing (block) theme for oaf.org.au. **The repo *is* the theme** — it lives at `wp-content/themes/oaf-wp-blocktheme` on a site. There is **no build step** (no webpack/npm bundling): source files ship as-is. Tests are PHPUnit only, in two suites (see `tests/README.md`). PHP 8.3+, WordPress 6.6+.

## Commands

```sh
composer install              # install dev tooling (PHPCS + WPCS) — required before linting
composer run phpcs            # lint all PHP (CI runs this on PRs + push to main)
composer run phpcbf           # auto-fix PHPCS violations where possible
composer run test             # fast unit tests (CI runs these too)
composer run test:integration # tests on real WordPress in wp-env's test container; needs `wp-env start` first (CI: integration.yml)

wp-env start                  # boot WordPress with this repo as the active theme (wp-env comes via mise)
wp-env run cli wp <command>   # run WP-CLI against the dev site
sh .wp-setup.sh               # seed the dev site: permalinks, the standard pages (from patterns), reading settings

mise run bump <level>         # cut a release: bump style.css, roll CHANGELOG, tag, push, publish the GitHub Release (level = major|minor|patch|X.Y.Z)
```

CI runs three workflows on PRs: `.github/workflows/php.yml` (`composer validate --strict`, a `php -l` syntax sweep, `composer run phpcs`, `composer run test`), `.github/workflows/integration.yml` (the integration suite in wp-env) and `.github/workflows/changelog.yml` (the changelog rule - see `CONTRIBUTING.md`, which owns the changelog and release workflow). On some networks `wp-env`/Node needs `NODE_OPTIONS=--network-family-autoselection-attempt-timeout=5000` to avoid connection timeouts.

## Deployment: Git Updater

Connected sites self-update via the Git Updater plugin tracking `main`, which offers an update **only when `Version:` in `style.css` increases**. So merging a PR to `main` does not ship it: a release is a deliberate version bump, cut per the "Cutting a release" steps in `CONTRIBUTING.md` (don't restate or improvise them). The `GitHub Theme URI` / `Primary Branch` headers in `style.css` drive Git Updater.

## Architecture

**Styling is split deliberately.** `theme.json` (schema v3) owns the palette, the self-hosted fonts (Fira Sans + Merriweather registered via `fontFace`, files in `assets/fonts/`), layout, and element/heading styles. `style.css` holds *all* bespoke `.oaf-*` component styling, hand-ported from a design handoff — it is the single stylesheet, enqueued on the front end and also loaded into the editor via `add_editor_style()` so both match. `.oaf-ct` is the container primitive; full-bleed "bands" are `alignfull` groups wrapping an inner `.oaf-ct`.

**Header and footer are patterns, not template parts.** `patterns/header.php` and `patterns/footer.php` are PHP so they can resolve bundled theme image URLs (`get_template_directory_uri()`) and read theme settings. The `parts/*.html` files are thin wrappers that just `<!-- wp:pattern -->` those patterns. Editing the header/footer means editing the pattern PHP.

**Pattern pages ship as patterns; everything else is templates.** The seven pattern pages (about, collection, people, contact, donate, other ways to give, licence) exist as `patterns/page-*.php`. Once created they are normal editable pages whose content is a single `wp:pattern` reference — so their real markup is in the pattern file, not the page. Home, blog, single, archive, search and 404 are driven by `templates/*.html`.

**`functions.php` wires up `inc/` modules.** Loaded on the front end: `options.php`, `people.php`, `contributors.php`, `avatars.php`, `byline.php`, `stats.php`, `required-pages.php`, `contact-form.php`, `templates.php`. Loaded in admin and under WP-CLI only: `reconcile-pages.php`. Loaded only in admin: `pages.php`, `admin.php`, `contributors-admin.php`.

- **Settings** (`inc/options.php` + `inc/admin.php`): one option `oaf_theme_options`, read everywhere via `oaf_option()`, each field falling back to a design default. Drives the footer's editable values (name/ABN, socials, sister-service links, Acknowledgement of Country) and the Raisely embed. Admin screen: **Appearance → OAF Theme**.
- **Required pages** (`inc/required-pages.php`): the one definition of the pages the theme expects (slug, pattern, template, parent), loaded everywhere. Add a page there, not in the seed script or a regex; `RequiredPagesTest` checks it against `patterns/`, `theme.json` and `.wp-setup.sh`. Terms are in `CONTEXT.md`.
- **Reconciling the required pages** (`inc/reconcile-pages.php`): the write policy, with no output. `oaf_reconcile_required_pages( 'create' | 'recreate', $slugs )` returns a plain result per page (`created`, `overwritten`, `repaired`, `unchanged`, `trashed` or `error`, with WordPress's reason). "Create required pages" is **idempotent**: existing pages are left as they are apart from replacing a stale template. Pattern pages get the `page-no-title` template so `page.html`'s title hero doesn't double up with the pattern's own hero. The admin screen (`inc/pages.php`) and the dev seed (`.wp-setup.sh`, via `wp eval`) both call it; anything that saves pages needs real WordPress, so test it in `tests/integration/`.
- **People** (`inc/people.php`): a `People` custom post type + `Groups` taxonomy (seeded Team / Board) + a Role meta box + Order. Rendered by the `oaf/people-grid` dynamic block, not page markup.
- **Avatars** (`inc/avatars.php`): overrides Gravatar with People photos via `pre_get_avatar_data`, falling back to a coloured initials circle. Set `$args['url']` + `found_avatar` there to fully short-circuit Gravatar.
- **Byline** (`inc/byline.php`): adds the author's job title (the People Role) under their name in the `oaf-byline` post-author block, matched by display name like avatars. Front end only, so the Site Editor preview does not show it.
- **Stats** (`inc/stats.php`): pulls live numbers from the `wp-alaveteli-stats` plugin when present. `oaf_stat()` returns already-escaped markup — it is whitelisted as a custom escaping function in `phpcs.xml.dist`, so do not re-escape at call sites.
- **Contact form** (`inc/contact-form.php`): the contact page pattern is a single Jetpack multi-step form; this module routes each submission to the right inbox by enquiry type via `contact_form_to` / `contact_form_subject`. Keep the field-select options in `patterns/page-contact.php` in sync with `oaf_contact_routes()`.

**Three dynamic blocks** (`blocks/*/render.php`, registered from `block.json` in `functions.php`): `raisely-donation-form` renders the embed snippet stored in settings; `people-grid` lists People by group; `contributors` shows cached GitHub contributors (`inc/contributors.php`) with self-hosted avatars. Their `editor.js` + `editor.asset.php` are plain (no JS build).

## PHPCS conventions

`phpcs.xml.dist` uses WordPress-Extra + WordPress-Docs + PHPCompatibilityWP. Intentional deviations already encoded there (don't "fix" them):
- The global prefix is `oaf` (under the sniff's 4-char minimum, but explicitly allowed). All globals must still carry it.
- `oaf_stat()` is registered as an escaping function (see Stats above).
- `*.asset.php` block filenames are exempt from the hyphenation sniff.

Escape late (at output), and match the surrounding file's WPCS-clean style — CI will reject anything that isn't.

## Contributing

The local `CONTRIBUTING.md` owns what is specific to this repo: dev setup, the changelog rule, versioning, and cutting a release. Everything else (branch naming, draft PRs and assignees, DCO sign-off, AI disclosure, org-wide agent conventions) comes from [`openaustralia/.github`](https://github.com/openaustralia/.github). Fetch the current versions rather than relying on a copy:

`curl -fsSL https://raw.githubusercontent.com/openaustralia/.github/main/.github/CONTRIBUTING.md`

`curl -fsSL https://raw.githubusercontent.com/openaustralia/.github/main/AGENTS.md`

Any equivalent fetch of those URLs works (web fetch, or `gh api` if the GitHub CLI
is installed); don't assume a particular tool is present.

This is a public-facing OAF site: keep all copy non-partisan and in Australian English, no em dashes, and write "people", not "users".
