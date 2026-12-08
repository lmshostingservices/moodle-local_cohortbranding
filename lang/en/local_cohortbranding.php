<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Cohort Branding - Language strings
 *
 * Improved wording, inline help text, warnings
 *
 * @package    local_cohortbranding
 * @copyright  2025 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['add'] = 'Add cohort branding';
$string['apicredentials'] = 'API Credentials';
$string['apicredentials_desc'] = 'Enter your LMS Labs credentials to enable plugin unlock verification. These credentials are available from your LMS Labs dashboard at lms-labs.com.';
$string['apikey'] = 'API Key';
$string['apikey_desc'] = 'Your API Key from the LMS Labs dashboard.';
$string['brandingcreated'] = 'Cohort branding has been created successfully.';
$string['brandingdeleted'] = 'Cohort branding has been deleted successfully.';
$string['brandingsaved'] = 'Cohort branding has been saved successfully.';
$string['cachedef_invalidationevents'] = 'Cohort branding cache invalidation events.';
$string['cachedef_userbranding'] = 'Cached branding settings per user for performance.';
$string['cancel'] = 'Cancel';
$string['centralconfig_fallback'] = '(Fallback - Central Config takes priority if installed)';
$string['clearlogourl'] = 'Remove the stored logo URL';
$string['cohort'] = 'Cohort';
$string['cohort_help'] = 'Select the cohort to apply branding to. Users in this cohort will see the custom branding when they log in.';
$string['cohortbranding:manage'] = 'Manage cohort branding settings';
$string['cohortbranding:view'] = 'View cohort branding settings';
$string['cohorthasbranding'] = 'This cohort already has branding configured. Edit the existing branding instead.';
$string['confirm'] = 'Confirm';
$string['confirmdelete'] = 'Are you sure you want to delete branding for this cohort? This action cannot be undone.';
$string['csswarning'] = 'Warning: Custom CSS can affect site appearance. Test changes on a staging site first.';
$string['csv_import'] = 'Import from CSV';
$string['csv_import_another'] = 'Import another CSV';
$string['csv_import_howto'] = 'How bulk CSV import works:';
$string['csv_import_logofailed'] = 'Logo for "{$a->name}" could not be downloaded ({$a->error}). The logo URL has been kept as a fallback; you can upload a file on the edit page.';
$string['csv_import_logosstored'] = '{$a} logo(s) downloaded and stored as uploaded files.';
$string['csv_import_step1'] = 'Prepare a CSV file with a header row containing at least a <code>name</code> column';
$string['csv_import_step2'] = 'Add a <code>url</code> column — each school site is scraped for its logo and brand colour automatically';
$string['csv_import_step3'] = 'Review the preview table, adjust any colours or logos, then confirm the import. Logos are downloaded and stored in Moodle.';
$string['csv_import_step4'] = 'Cohorts are created automatically if they don\'t already exist; branding records are saved and ready to go';
$string['csv_import_success'] = '{$a} cohort branding record(s) created successfully.';
$string['csv_upload'] = 'Select CSV file';
$string['csv_upload_scrape'] = 'Upload & Scrape Sites';
$string['debuglog'] = 'Diagnostic messages';
$string['debuglog_desc'] = 'Show Cohort Branding diagnostic messages on screen while developer debugging is on. Leave off unless you are troubleshooting.';
$string['delete'] = 'Delete';
$string['edit'] = 'Edit branding';
$string['enabled'] = 'Enabled';
$string['enabled_desc'] = 'Enable this branding. Disabled brandings are saved but not applied.';
$string['enabled_help'] = 'Toggle this off to temporarily disable branding without deleting the configuration.';
$string['fontfamily'] = 'Font family';
$string['fontfamily_desc'] = 'Custom font for this cohort (optional). Select a Google Font or leave empty to use the theme default.';
$string['fontfamily_help'] = 'The font URL will be automatically populated when you select a font. Custom fonts are loaded from Google Fonts.';
$string['fonturl'] = 'Font URL';
$string['fonturl_desc'] = 'Google Fonts CSS URL (auto-populated when you select a font above).';
$string['fonturl_help'] = 'This should be a Google Fonts embed URL. Only trusted font sources are allowed for security.';
$string['invalidcohortid'] = 'Invalid cohort ID provided.';
$string['invalidcolor'] = 'Invalid colour format. Please use hex format (e.g., #FF5500).';
$string['logofile'] = 'Logo';
$string['logofile_desc'] = 'Upload the logo image for this cohort (PNG, SVG, JPG, GIF, WebP or ICO; recommended around 200x50 pixels). It replaces the site logo for users in this cohort.';
$string['logourl'] = 'Logo URL';
$string['logourl_current'] = 'This cohort currently uses a logo from a URL (for example, set by CSV import). Upload a file above to replace it.';
$string['logourl_desc'] = 'Full URL to the custom logo image (HTTPS recommended). The logo will replace the site logo for users in this cohort.';
$string['logourl_help'] = 'Enter a secure HTTPS URL to your organisation logo. Recommended size: 200x50 pixels. Supported formats: PNG, SVG, JPG.';
$string['logourl_overridden'] = 'A logo URL is also stored for this cohort, but the uploaded file takes precedence.';
$string['managebranding'] = 'Manage cohort branding';
$string['nobrandings'] = 'No cohort brandings have been configured yet. Click "Add cohort branding" to get started.';
$string['nocohorts'] = 'No cohorts available. Create a cohort first before adding branding.';
$string['pluginname'] = 'Cohort Branding';
$string['primarycolor'] = 'Primary colour';
$string['primarycolor_desc'] = 'Main brand colour for header bar, primary buttons, and navigation links.';
$string['primarycolor_help'] = 'This colour is used for the top navigation bar and primary action buttons. Choose a colour that provides good contrast with white text.';
$string['priority'] = 'Priority';
$string['priority_desc'] = 'When a user belongs to multiple cohorts with branding, the highest priority wins (0-99999).';
$string['priority_help'] = 'If a user is in multiple cohorts with branding configured, the branding with the highest priority number will be applied. Use this to create a hierarchy of branding rules.';
$string['privacy:metadata:fontprovider'] = 'If a cohort branding uses a web font (for example Google Fonts), each member browser downloads the font from that provider. No Moodle data is sent, but the provider sees the browser request.';
$string['privacy:metadata:fontprovider:ipaddress'] = 'The IP address of the browser that downloads the font.';
$string['privacy:metadata:fontprovider:useragent'] = 'The user agent string of the browser.';
$string['privacy:metadata:lmslabs'] = 'The plugin asks lms-labs.com whether this site has unlocked it. No user data is sent.';
$string['privacy:metadata:lmslabs:siteid'] = 'The Site ID and API key that identify this Moodle site at lms-labs.com.';
$string['savechanges'] = 'Save changes';
$string['scrape_badurl'] = 'Invalid website address.';
$string['scrape_fetchfailed'] = 'Could not fetch the website (connection failed or empty response).';
$string['scrape_nourl'] = 'No website address given.';
$string['secondarycolor'] = 'Secondary colour';
$string['secondarycolor_desc'] = 'Secondary brand colour for headings, secondary buttons, and hover states.';
$string['secondarycolor_help'] = 'This colour is used for page headings and secondary buttons. It should complement your primary colour.';
$string['selectcohort'] = 'Select a cohort';
$string['siteid'] = 'Site ID';
$string['siteid_desc'] = 'Your unique Site ID from the LMS Labs dashboard.';
$string['unlock_required'] = 'This plugin requires 1000 AI credits to unlock. Please visit your LMS Labs dashboard at lms-labs.com to unlock this plugin.';
$string['urlwarning'] = 'Only HTTPS URLs are recommended for security.';
