# Changelog

All notable changes to the OpenAustralia Foundation block theme are documented
in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project aims to follow [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

Changes land under [Unreleased] as they are merged. Merging to `main` does not
ship them: connected sites only update when the `Version` header in `style.css`
increases, which happens as a deliberate release (see
[CONTRIBUTING.md](CONTRIBUTING.md)).

## [Unreleased]

### Added

- Blog posts now show the author's job title under their name. It comes from the
  Role on their entry under People, and is left off if they have none.

### Changed

- The donate band now says we are also funded by organisations that pay to use
  some of our services, not only by donations.

## [1.7.3] - 2026-11-05

### Changed

- The "Other ways to give" page (`/donate/alternatives/`) now matches the
  content currently on the live site. It leads with why card donations are the
  most efficient for a small charity. Bank and PayID details are no longer
  printed on the page: people are asked to email us for them instead, and
  cheques are no longer offered. The explanation of why we've stepped away from
  PayPal is kept.

## [1.7.2] - 2026-10-15

### Fixed

- "Re-create selected" in Appearance > OAF Theme failed with "Could not be
  re-created" for any page still carrying a template from the old classic
  theme, such as Donate. WordPress rejected the stale template while saving
  the page. The re-create now sets the theme's own template as part of the
  save, which also repairs the page's stored template.

### Changed

- The pages the theme expects (Home, Blog and the seven pattern pages) are now
  defined in one place, `inc/required-pages.php`, instead of being repeated in
  the template fallback, the contact-form script check and the dev seed script.
  A page counts as a pattern page when its content references one of those
  patterns, which is exactly what "Create required pages" writes. A page whose
  pattern an editor has detached into ordinary blocks no longer gets the
  stale-template fallback. Nothing else changes for visitors.
- The dev seed (`.wp-setup.sh`) now creates pages through the same code as the
  admin button, so it also creates "Other ways to give" under Donate, which it
  used to skip.
- "Create required pages" in Appearance > OAF Theme now also replaces a page
  template left over from the old theme on a page that already exists, such as
  Donate. Only the template changes: the page's content, title and status are
  left as they are. The result notice lists any pages it repaired.
- When a page can't be created or re-created, the notice now says why, for
  example "Could not be re-created: donate (invalid_page_template)". It also no
  longer says "No new pages were needed" when a page failed.

## [1.7.1] - 2026-10-14

### Fixed

- The Raisely donation form was squeezed to about 107px wide on a phone. The
  Donate page still carried a template from the old classic theme, so it fell
  back to the generic page layout and was wrapped in a second hero and padded
  band (which also gave it two headings). A page that names a template the
  theme doesn't have, and whose content is one of the theme's own page
  patterns, now renders with the "Page (no title)" template. The stored page
  setting is left as it is.
- Every page was cramped on phones: WordPress adds its own side padding to any
  coloured Group, and that stacked on the theme's gutter, leaving a 270px
  column on a 390px phone. The theme's full-width bands now take their side
  gutter from the inner container only.
- On tablets (782 to 1023px) the Donate form now has a fixed 400px column
  instead of half the width, so it is no longer narrower than on a phone, and
  the form card uses less padding on phones.
- Below 1024px the masthead uses the two-line OAF logo, with a larger Donate
  button to match its height. On phones the logo, menu button and Donate
  button now share one row instead of wrapping onto two, and on tablets the
  nav links no longer wrap onto a second line.
- Category links on posts and listings, and the page numbers in pagination,
  now meet the 24px minimum target size (WCAG 2.2, 2.5.8).

## [1.7.0] - 2026-09-09

### Fixed

- The links in the mobile menu overlay were hard to tap: they inherited the
  desktop masthead's 14.5px type and carried no padding, leaving each one a
  roughly 22px-tall target hugging the panel edge. Inside the open overlay
  they now render at 22px with padding that takes each target past the 44px
  minimum tap size (WCAG 2.5.5), and the labels are inset to the same 22px
  gutter the rest of the mobile layout uses. The desktop and tablet nav are
  untouched.

### Changed

- The footer is now the [OAF Standard Footer](https://github.com/openaustralia/oaf-standard-footer)
  (v2.0.1), replacing the theme's own hand-ported footer. The stylesheet is
  vendored at `assets/css/oaf-footer.css` with the `oaf-footer--oaf` surface
  preset, and the markup in `patterns/footer.php` follows the canonical
  `oaf-footer.html`. With it come the governed wording updates: the charity
  sentence now opens with the Foundation's name and describes it as "a public
  digital online library", and the sister-sites row reads "Our collections"
  instead of "Our services". The OAF wordmark is now inlined SVG coloured with
  `currentColor` rather than a bundled image, and the ACNC Registered Charity
  Tick SVG is replaced with the unaltered ACNC master the standard footer
  carries. The theme's editable settings (name, ABN, register links, collection
  and social links, Acknowledgement of Country) keep driving the footer, and
  the copyright + content licence row remains below the standard rows, restyled
  to match them.

## [1.6.0] - 2026-09-04

### Changed

- The vision and mission statement on the homepage, so it matches how the rest
  of the site describes us. It now names the library and says that people can
  act on what they find, not only read it. It also no longer says "voters",
  which was narrower than who the Collections actually serve, and it restores
  the wording "transform democracy in Australia" from the full statement on the
  about page.

## [1.5.0] - 2026-09-04

### Added

- A copyright and content licence notice in the footer. It states that, unless
  otherwise stated, content on the site may be reused under the Creative Commons
  Attribution-NonCommercial-ShareAlike 4.0 International licence, alongside the four
  Creative Commons icons (CC, BY, NC, SA) linking to the licence deed. The icons are
  bundled with the theme rather than hotlinked, so rendering a page makes no
  third-party request. This restores a
  statement the previous oaf.org.au theme carried and the move to this theme
  dropped, updated from the superseded 3.0 Australia licence. Creative Commons
  no longer ports licences to individual countries, so 4.0 International is the
  successor to 3.0 Australia.
- A Licence page at `/licence/`, covering how to credit us, what the licence
  does not cover (our name and logos, the ACNC Registered Charity Tick,
  photographs of people, and the bundled typefaces), and the separate GPL
  licence on the theme's code. **After updating, run "Create required pages"
  under Appearance -> OAF Theme to create it.** Until it exists, the footer
  notes the exceptions as plain text rather than linking to a page that is not
  there.
- `docs/adr/0001-content-licence-cc-by-nc-sa-4-0.md`, recording why the site is
  licensed this way and noting that whether to drop the NonCommercial term is an
  open question for the board.

## [1.4.1] - 2026-07-21

### Added

- A "GitHub access token" field under Appearance → OAF Theme (Contributors
  section), so the token that lifts the GitHub API rate limit for the
  contributors refresh can be set from wp-admin instead of only via the
  `OAF_GITHUB_TOKEN` constant in `wp-config.php`. The token is stored write-only
  (never redisplayed), a "Remove" checkbox clears it, and the constant still
  takes precedence when set.

## [1.4.0] - 2026-07-20

### Added

- A Contributors section on the People page that thanks the volunteer
  open-source contributors across our projects, shown as one combined,
  de-duplicated grid. Contributors are pulled from the GitHub API and merged by
  login with bot accounts filtered out, and their avatars are self-hosted and
  refreshed weekly in the background, so rendering the page makes no third-party
  request and leaks no visitor IP to GitHub.
- Admin controls for the Contributors section, under Appearance → OAF Theme: an
  "Exclude usernames" field to hide specific GitHub logins from the grid (each
  hidden person's cached avatar is deleted on the next refresh), and a "Refresh
  now" button that updates the list on demand and shows when it last updated and
  whether the last attempt succeeded.

### Changed

- The footer now renders the ACNC Registered Charity tick as an inline SVG
  instead of a raster image, so the logo stays crisp at any size.
- The navigation now collapses to the hamburger across the whole small-tablet
  range (600-781px), matching where the rest of the masthead reflows.
  Previously WordPress core's fixed 600px breakpoint left the full horizontal
  nav showing and wrapping to a second row between 600px and 781px.

### Fixed

- Mobile navigation overlay: the open hamburger menu no longer clips its links
  against the right edge. The masthead's `margin-left:auto` (which right-aligns
  the desktop nav) was leaking onto the nav container inside the open overlay,
  shrinking it and pushing "Collection" off-screen. The margin is now reset
  within `.is-menu-open` and the panel padded so links sit flush-left.

## [1.3.0] - 2026-07-06

### Changed

- Copy edits to the homepage and People page (Adam's feedback).

## [1.2.0] - 2026-07-01

### Changed

- Reworked the Contact page form from a per-enquiry accordion into a single
  Jetpack multi-step form (progress indicator, Back/Next navigation): step 1
  asks what the enquiry is about, step 2 collects details, step 3 the message
  and an optional file attachment.
- Routing now happens in PHP (`inc/contact-form.php`) via the `contact_form_to`
  and `contact_form_subject` filters, keyed on the step-1 choice: general
  (`contact@oaf.org.au`), media (`media@oaf.org.au`, `[Media Contact]`) and
  government or law enforcement (`exec@oaf.org.au`, `[OAF Contact: Gov/LEO]`),
  with each service routed to its own `contact@` address.
- Warmer, mySociety-inspired copy, including a "check the service's help page
  first" nudge on step 1.

### Added

- Reactive step-1 behaviour (`assets/js/contact-form.js`): choosing a specific
  service shows a "contact that team directly" link, and every enquiry except
  media and government/law enforcement shows a "we are not the government"
  notice.

### Fixed

- The file-upload field now renders its visible, clickable drop zone. The
  previous markup omitted the inner dropzone block, so the upload control
  collapsed to zero height and could not be used.

## [1.1.0] - 2026-07-01

### Changed

- Rebuilt the Contact page pattern around a working contact form. The old
  placeholder `<form>` (a Custom HTML block that never sent mail and was stripped
  by WordPress.com's content sanitiser) is replaced with Jetpack Form blocks,
  which survive sanitising and deliver submissions.
- The form is organised as an accordion by enquiry type, each routed to its own
  inbox with a subject prefix: general (`contact@oaf.org.au`, `[OAF Contact]`),
  media (`media@oaf.org.au`, `[Media Contact]`), and government or law
  enforcement (`exec@oaf.org.au`, `[OAF Contact: Gov/LEO]`, with organisation,
  phone and file-attachment fields and a "gov/LEO only" notice).
- Questions about a specific service now point people to that service's help
  page and support address (Right to Know, They Vote for You, PlanningAlerts,
  OpenAustralia.org.au) rather than a form.
- Removed the "We're not on Facebook, Instagram or X." line from the contact
  channels.

## [1.0.0] - 2026-07-01

First stable release: a full-site-editing (FSE) block theme for oaf.org.au,
carrying the OpenAustralia Foundation's maroon institutional brand.

### Added

- Full-site-editing setup driven by `theme.json`, with the block editor styled
  to match the front end.
- Templates for the front page, blog home, single posts, pages, archives,
  search and 404, plus a `page-no-title` template with a title hero.
- Reusable header and footer template parts.
- Block patterns for the site's key pages: home collection, home stats, about,
  collection, contact, donate and donate alternatives, people, plus header,
  footer and a donate band.
- Two custom blocks: People Grid and Raisely Donation Form.
- A People custom post type with a role taxonomy. Bios are stored as block
  markup, and a Quick Edit workflow manages each person's photo and role.
- Local avatars: People photos replace Gravatar for bylines and comments.
- Live statistics bridge that integrates with the Alaveteli Stats plugin when
  it is installed and degrades gracefully when it is not. Used by the home
  stats pattern.
- Admin tooling to create or recreate the site's required pages from patterns.
- A theme settings screen for editable options used by both the front end and
  the patterns.
- Self-hosted Fira Sans and Merriweather fonts (woff2 declared via `theme.json`
  `fontFace`), replacing an earlier Google Fonts CDN dependency.
- Maroon brand styling, including a dark-panel maroon variant.
- PHP_CodeSniffer with the WordPress Coding Standards (WPCS), enforced by a CI
  workflow that runs on pull requests.

### Versioning note

This theme ships updates through the Git Updater plugin, which tracks `main`
and reads the `Version` header in `style.css`. During early development the
version line briefly reached 1.1.0 and 1.1.1, then was re-baselined back through
0.0.x. 1.0.0 (2026-07-01) marks the first stable release under the consolidated
numbering and supersedes those earlier development builds.

[Unreleased]: https://github.com/openaustralia/oaf-wp-blocktheme/compare/v1.7.3...HEAD
[1.7.3]: https://github.com/openaustralia/oaf-wp-blocktheme/compare/v1.7.2...v1.7.3
[1.7.2]: https://github.com/openaustralia/oaf-wp-blocktheme/compare/v1.7.1...v1.7.2
[1.7.1]: https://github.com/openaustralia/oaf-wp-blocktheme/compare/v1.7.0...v1.7.1
[1.7.0]: https://github.com/openaustralia/oaf-wp-blocktheme/compare/v1.6.0...v1.7.0
[1.6.0]: https://github.com/openaustralia/oaf-wp-blocktheme/compare/v1.5.0...v1.6.0
[1.5.0]: https://github.com/openaustralia/oaf-wp-blocktheme/compare/v1.4.1...v1.5.0
[1.4.1]: https://github.com/openaustralia/oaf-wp-blocktheme/compare/v1.4.0...v1.4.1
[1.4.0]: https://github.com/openaustralia/oaf-wp-blocktheme/compare/v1.3.0...v1.4.0
[1.3.0]: https://github.com/openaustralia/oaf-wp-blocktheme/compare/v1.2.0...v1.3.0
[1.2.0]: https://github.com/openaustralia/oaf-wp-blocktheme/compare/v1.1.0...v1.2.0
[1.1.0]: https://github.com/openaustralia/oaf-wp-blocktheme/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/openaustralia/oaf-wp-blocktheme/releases/tag/v1.0.0
