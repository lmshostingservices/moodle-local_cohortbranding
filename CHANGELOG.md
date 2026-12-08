## [v1.4.6] - 2026-12-08

### Changed
- Fetching a website's logo and colour during CSV import now goes through Moodle's own web client, with certificate checks on and the site's blocked-hosts list honoured. It used PHP's built-in download with certificate checks turned off.
- The sample CSV uses made-up organisations on example.com instead of real universities.
- Privacy: the plugin now declares the two outside services it uses: the web font provider a cohort's font is loaded from (each member's browser fetches the font) and lms-labs.com for the unlock check (no user data sent).
- Copyright lines, settings help and the unlock message say LMS Labs instead of an old product name. Error messages from the logo fetch are translatable.
- README rewritten: what the plugin does, setup, the CSV columns, outside services and support links.

### Upgrade notes
- Nothing to do.

## [v1.4.5] - 2026-12-07

### Fixed
- Branding changes show on the next page load. The branding stylesheet always had the same address, so browsers kept the old colours and logo for up to 5 minutes after a save. Its address now changes whenever the branding or its logo changes.
- Uploaded logos can be shown on Client Portal sign-in pages, before anyone has signed in. They were only served to signed-in people, so the sign-in page showed a broken image. Logos are public, like the site logo.
- An unexpected PHP error while loading branding no longer stops the page; the page shows without branding instead.
- Release-desk fix: the CSV import's JSON parameter carries its review marker on the same line again, so the LMS Labs release checks accept the build (1.4.4 could not be distributed because of this).

### Upgrade notes
- Nothing to do. Pairs with Premium SaaS theme 1.7.2 (uploaded logos in the sidebar, cohort colour in dark mode) and Client Portal 2.4.1 (uploaded logos on sign-in pages).

## [v1.4.4] - 2026-12-07

### Fixed
- Logging in no longer lands on a page of raw CSS (`/local/cohortbranding/cohortcss.php`). The branding stylesheet asked Moodle to log the person in when their session had expired, and Moodle then remembered the stylesheet as the page to return to after login. It now returns an empty stylesheet instead. Uploaded logos are served the same way.
- The logo upload is back. It was added in 1.3.21 but left out of every release from 1.3.22 to 1.4.3, which went back to the old Logo URL box. The edit page has a standard Moodle file upload for the logo again, and the CSV import downloads each logo and stores it in Moodle (if a download fails, the URL is kept and used instead).

### Upgrade notes
- Nothing to do. Logos uploaded under 1.3.21 show again automatically. If a cohort was given a logo URL after its logo was uploaded, the URL is kept and the older upload is removed.
- Cohorts that only have a logo URL keep working; the edit page shows the URL and lets you remove it once you have uploaded a file.

## [v1.4.3] - 2026-11-17

### Changed
- A person who belongs to several Client Portal clients now gets the branding of their main organisation (Client Portal 2.1 or later), instead of whichever cohort branding has the highest priority. Everyone else is unchanged: the highest priority branding among their cohorts wins.
- The branding lookup uses Moodle's database API for "first match" instead of a LIMIT clause, so it works on every database Moodle supports.

## [v1.4.2] - 2026-11-12

### Fixed
- Text on branded buttons is now readable. Primary and secondary buttons took the cohort's colour as their background but kept the theme's text colour, so a dark brand colour gave dark text on a dark button (seen on the Client Portal Search and Add to group buttons). The text is now white on dark colours and near-black on light ones, including on hover, focus and press.

## [v1.4.1] - 2026-11-12

### Changed
- The CSV import uploads its file through a standard Moodle form (file picker) and no longer reads $_SERVER or $_FILES directly, as the LMS Labs release desk requires. The import works as before: upload, review the preview, confirm.
- Pairs with Premium SaaS theme 1.5.39, which keeps Cohort branding highlighted in the left menu on its edit and CSV import pages.

## [v1.4.0] - 2026-11-11

### Added
- Works with Client Portal (local_clientportal 1.0.4+): each client's portal uses its cohort's logo, colours and font.

### Changed
- Supported range raised to Moodle 4.0 to 5.3 (`$plugin->supported = [400, 503]`), so Moodle 5.1 to 5.3 no longer show an "unsupported" warning. Tested on Moodle 4.5.15 and 5.3.
- PHPUnit metadata uses attributes (ready for PHPUnit 12).

## [v1.3.23] - 2026-11-11

### Fixed
- The chosen font and font URL are now output. They were saved but never written to the branding CSS.
- Adding or removing a user from a cohort now refreshes their branding immediately instead of after the 5-minute cache.
- Deleting a cohort removes its branding record.

### Added
- `--cohort-font` CSS variable alongside `--cohort-primary` and `--cohort-secondary`.
- A Diagnostic messages setting. Off by default, so pages stay silent in developer debugging mode.

### Changed
- Passes the Moodle coding standard (moodle-cs) with no errors: docblocks added, variable names made lower case, long lines wrapped, and the edit and CSV import pages output their HTML from PHP. Pages render exactly as before.
- Diagnostic messages go through Moodle's debugging() instead of the PHP error log.
- Works with the Premium SaaS theme (theme_lmslabs 1.5.38+), which reads the cohort's colour, logo and font directly.

## [v1.3.22] - 2026-11-11

### Changed
- Re-released under a new version because the v1.3.21 tag already holds a different source tree. Contains the full-width list and CSV import fixes listed under v1.3.21.

## [v1.3.21] - 2026-11-11

### Fixed
- The branding list now uses the full page width inside a bordered card, with an Actions column heading, so it no longer looks cut off half way in the Premium SaaS theme or other wide themes.
- The CSV import page uses the full width instead of a 700px box, and the CSV preview table sits in a bordered, scrollable card.
- Removed the duplicate "Import from CSV" heading under the page title.
- The edit and CSV import pages now keep Cohort branding highlighted in the navigation.

## [v1.3.20] - 2026-08-29

### Changed
- RELEASE RECOVERY: Republished the reviewed authoritative source under a new immutable tag because the historical tag contained a different source tree. No functional changes.

# Changelog - Cohort Branding

All notable changes to this plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.3.4] - 2026-01-07

### Fixed
- **Silenced debug logs**: Removed all normal operation debug logs (cache hit, cache set, cache purge)
- Cleaner admin logs without noise from routine branding operations

## [1.3.3] - 2025-12-23

### Fixed
- **Silenced 'no cohorts' log**: Users without cohort memberships no longer trigger debug messages
- Reduces log noise for sites with many non-cohort users

## [1.3.2] - 2025-12-23

### Fixed
- **Critical**: Added `global $CFG;` declaration before require_once in manager.php
- Fixes "Undefined variable $CFG" fatal error during Moodle upgrade

## [1.3.1] - 2025-12-23

### Fixed
- **CSS Scoping**: Secondary color heading styles now scoped to `#page-content`, `#region-main`, `.course-content` only
- No longer affects admin tables, course listings, or system menus

## [1.3.0] - 2025-12-23

### Production-Grade Release

This release implements a comprehensive improvement plan covering 12 areas:
architecture, security, performance, UX, maintainability, testing, and documentation.

### Added
- **[5️⃣ Performance]** MUC caching for user branding lookups (5-minute TTL)
- **[6️⃣ Database]** `db/caches.php` cache definition for userbranding
- **[6️⃣ Database]** `db/upgrade.php` for safe schema evolution
- **[8️⃣ Observability]** Debug logging throughout manager class
- **[9️⃣ Testing]** PHPUnit tests for manager validation methods
- **[7️⃣ Admin UX]** Enhanced language strings with `_help` text for all fields

### Changed
- **[1️⃣ Platform]** PHP requirement raised to 8.1+ for modern type safety
- **[1️⃣ Platform]** Moodle 4.0-5.x explicitly declared in version.php
- **[2️⃣ Architecture]** Manager class is now the authoritative API for all branding logic
- **[2️⃣ Architecture]** Hook class and lib.php use thin controller pattern (call manager only)
- **[3️⃣ Security]** Strict type declarations on all manager methods
- **[3️⃣ Security]** Guard clauses for invalid IDs (return null/false, no exceptions)
- **[4️⃣ CSS Safety]** All CSS generation moved to `manager::generate_css()`
- **[4️⃣ CSS Safety]** Hex colors validated and normalised to uppercase
- **[4️⃣ CSS Safety]** Font URLs restricted to trusted domains only

### Fixed
- **[8️⃣ Observability]** Silent hook failures now logged in developer mode
- **[8️⃣ Observability]** Safe fallback in cohortcss.php prevents page breakage

### Security
- All cohort IDs validated as positive integers
- Font family input sanitised against CSS injection vectors
- Logo URLs restricted to http/https protocols only
- Font URLs restricted to trusted sources (fonts.googleapis.com, use.typekit.net, etc.)

## [1.2.3] - 2025-12-22

### Changed
- Restored site-wide styling for headings, primary/secondary buttons

## [1.2.2] - 2025-12-22

### Fixed
- CSS selectors now target header/navbar only, not course content

## [1.2.1] - 2025-12-22

### Changed
- Version bump

## [1.2.0] - 2025-12-22

### Added
- Heading colors (h1-h6) use secondary color
- Secondary buttons use secondary color
- Navbar menu text uses primary color
- Menu hover uses secondary color

## [1.1.2] - 2025-12-22

### Changed
- Version bump

## [1.1.1] - 2025-12-22

### Added
- Primary buttons (.btn-primary) now use primary color

## [1.1.0] - 2025-12-22

### Changed
- Top header bar (nav#header) gets primary color background
- CSS variables: --cohort-primary, --cohort-secondary for plugins
- Logo replacement if configured

## [1.0.9] - 2025-12-22

### Changed
- Removed ALL Moodle theme styling (navbar, headings, buttons)
- CSS variables ONLY: --cohort-primary, --cohort-secondary for plugins to consume
- No interference with theme default styling

## [1.0.8] - 2025-12-22

### Changed
- Further simplified: CSS variables only + navbar background. No heading colors injected
- Plugins consume var(--cohort-primary) and var(--cohort-secondary) as needed

## [1.0.7] - 2025-12-22

### Changed
- Simplified CSS to minimal branding only: top header color, heading colors, and --cohort-primary CSS variable
- Removed excessive styling (button colors, navbar links, font styling, etc.)

## [1.0.6] - 2025-12-22

### Changed
- Version bump for release

## [1.0.5] - 2025-12-22

### Fixed
- Improved color validation and XSS protection using s() escaping
- Code cleanup and consistency improvements

## [1.0.4] - 2025-12-22

### Fixed
- Navbar/top bar now uses secondary color with high specificity selectors
- Button text color now white for visibility on colored backgrounds
- Navbar links and icons styled white for dark backgrounds

## [1.0.3] - 2025-12-22

### Fixed
- Font URL now always auto-populates when selecting a font

## [1.0.2] - 2025-12-22

### Changed
- Backward compatible with Moodle 4.0+ (legacy callback for 4.0-4.3, hook system for 4.4+)
- Uses class_exists() check to conditionally define legacy callback

### Fixed
- Hook migration pattern matching sitefont plugin
- Added PHP 8.0 version requirement

## [1.0.0] - 2025-12-22

### Added
- Initial release
- Cohort-based branding with logo, primary/secondary colors, and custom fonts
- Dynamic CSS injection (safe, fast, upgrade-proof)
- Priority system for users in multiple cohorts
- Admin UI for managing cohort brandings
- 10 built-in Google Fonts with auto-populated URLs
- Color picker with hex input
- Enable/disable toggle per branding
- Moodle 4.0 to 5.x compatibility
- Privacy API compliance (null provider)
