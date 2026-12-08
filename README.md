# Cohort Branding

## Summary

Give each Moodle cohort its own logo, colours and font, so every client, school or campus sees a site that looks like theirs.

## Description

Cohort Branding lets a site administrator brand Moodle per cohort. When a member of a branded cohort is signed in, Moodle shows that cohort's logo, primary and secondary colours and, if chosen, its web font. People outside any branded cohort keep the site's normal look. When someone belongs to several branded cohorts, the branding with the highest priority wins.

The cohort logo replaces the site logo in the top bar, so set a site logo first (Site administration > Appearance > Logos) or use a theme that shows one. Colours apply to the top-bar links, buttons and page headings.

Branding is applied as a small stylesheet of CSS variables (`--cohort-primary`, `--cohort-secondary`), so it works with Boost-based themes and other plugins can use the same colours.

## Features

- A logo, primary colour, secondary colour and optional web font for each cohort.
- Priority order for people in more than one branded cohort.
- An on/off switch for each branding, so it can be paused without losing its settings.
- CSV import: create many cohorts and their brandings at once. If a row gives a website address and no colour or logo, the import can read the site's theme colour and logo for you, and you can check and change them before anything is saved.
- Branding changes show on the next page load.

## Requirements

- Moodle 4.0 to 5.3, PHP 8.1 or later.
- An LMS Labs account with a Site ID and API key (from your dashboard at https://lms-labs.com). The plugin is unlocked once per site with LMS Labs credits.

## Installation

1. Install the ZIP from Site administration > Plugins > Install plugins, or extract it to `local/cohortbranding`.
2. Visit Site administration > Notifications to finish the install.
3. Enter your Site ID and API key at Site administration > Plugins > Local plugins > Cohort Branding.

## Usage

1. Go to Site administration > Appearance > Cohort Branding.
2. Choose a cohort, upload its logo, pick its colours and, if you want, a font, then save.
3. To set up many cohorts, use Import from CSV. The columns are `name`, `url`, `primary_color`, `logo_url` and `secondary_color`; download the sample file from the import page.

Capabilities: `local/cohortbranding:manage` (manage brandings, managers by default) and `local/cohortbranding:view`.

## Privacy and outside services

- No personal data is stored. Brandings belong to cohorts, not people.
- Web fonts: if a branding uses a font from a provider such as Google Fonts, each member's browser downloads the font from that provider, which sees the browser's IP address. Leave the font empty to avoid this.
- CSV import: when you ask it to, the import downloads the web page at the address in a row to read its logo and colour. Only use organisations' own sites or logos you have permission to use.
- lms-labs.com: the plugin sends the site's Site ID and API key to lms-labs.com to check that it is unlocked. No user data is sent.

## Support

- Documentation: https://lms-labs.com/docs
- Issues: https://github.com/lmshostingservices/moodle-local_cohortbranding/issues

## Licence

GNU GPL v3 or later. Copyright LMS Labs.

Moodle™ is a registered trademark of Moodle Pty Ltd.
