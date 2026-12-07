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
 * Cohort Branding - Manager service class
 *
 * Centralised logic with single responsibility
 * Strict typing, validation, capability checks
 * MUC caching for cohort branding lookups
 * Debug logging support
 *
 * @package    local_cohortbranding
 * @copyright  2025 AI Grader
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_cohortbranding;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/cohort/lib.php');

/**
 * Manager class for cohort branding operations.
 * This is the authoritative API for all branding logic.
 */
class manager {
    /** @var string Cache definition name */
    private const CACHE_AREA = 'userbranding';

    /** @var string File area for uploaded cohort logos (itemid = branding record id). */
    public const LOGO_FILEAREA = 'logo';

    /** @var int Maximum size of a logo downloaded during CSV import (5 MB). */
    public const LOGO_MAX_DOWNLOAD_BYTES = 5242880;

    /** @var int Cache TTL in seconds (5 minutes) */
    private const CACHE_TTL = 300;

    /**
     * Get the branding settings for a user based on their cohort memberships.
     * Returns the branding with highest priority if user belongs to multiple cohorts.
     * Uses MUC caching for performance.
     *
     * @param int $userid The user ID (must be positive integer)
     * @return object|null The branding record or null if none found
     */
    public static function get_user_branding(int $userid): ?object {
        global $DB;

        // Validate user ID strictly.
        if ($userid <= 0) {
            self::debug_log("Invalid user ID: {$userid}");
            return null;
        }

        // Check MUC cache first.
        $cache = \cache::make('local_cohortbranding', self::CACHE_AREA);
        $cachekey = 'user_' . $userid;
        $cached = $cache->get($cachekey);

        if ($cached !== false) {
            return $cached === 'null' ? null : $cached;
        }

        // Get user's cohorts.
        $cohorts = cohort_get_user_cohorts($userid);
        if (empty($cohorts)) {
            // No debug log - this is a normal case, not worth logging.
            $cache->set($cachekey, 'null');
            return null;
        }

        $cohortids = array_keys($cohorts);

        // A person in several Client Portal clients gets their main organisation's branding.
        $result = self::main_client_branding($userid, $cohortids);

        if (!$result) {
            // Otherwise the highest priority branding among their cohorts.
            [$insql, $params] = $DB->get_in_or_equal($cohortids, SQL_PARAMS_NAMED);
            $params['enabled'] = 1;
            $records = $DB->get_records_sql(
                "SELECT *
                   FROM {local_cohortbranding}
                  WHERE cohortid $insql
                        AND enabled = :enabled
               ORDER BY priority DESC, id ASC",
                $params,
                0,
                1
            );
            $result = $records ? reset($records) : null;
        }

        // Cache the result.
        $cache->set($cachekey, $result ?? 'null');

        return $result;
    }

    /**
     * Branding of the person's main organisation in Client Portal (2.1 or later), when they belong to it and it has
     * enabled branding.
     *
     * @param int $userid
     * @param int[] $cohortids the person's cohorts
     * @return object|null
     */
    private static function main_client_branding(int $userid, array $cohortids): ?object {
        global $DB;
        $people = '\\local_clientportal\\people';
        if (!class_exists($people) || !method_exists($people, 'main_client')) {
            return null;
        }
        try {
            $clientid = $people::main_client($userid);
            if (!$clientid) {
                return null;
            }
            $cohortid = (int)$DB->get_field('local_clientportal_client', 'cohortid', ['id' => $clientid]);
            if (!$cohortid || !in_array($cohortid, array_map('intval', $cohortids), true)) {
                return null;
            }
            $record = $DB->get_record('local_cohortbranding', ['cohortid' => $cohortid, 'enabled' => 1]);
            return $record ?: null;
        } catch (\Throwable $e) {
            self::debug_log('Main organisation lookup failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Invalidate cache for a specific user or all users.
     *
     * @param int|null $userid User ID or null to invalidate all
     */
    public static function invalidate_cache(?int $userid = null): void {
        $cache = \cache::make('local_cohortbranding', self::CACHE_AREA);

        if ($userid !== null) {
            $cache->delete('user_' . $userid);
        } else {
            $cache->purge();
        }
    }

    /**
     * Get all branding records with cohort names.
     *
     * @return array Array of branding records with cohort info
     */
    public static function get_all_brandings(): array {
        global $DB;

        $sql = "SELECT b.*, c.name as cohortname, c.idnumber as cohortidnumber
                FROM {local_cohortbranding} b
                JOIN {cohort} c ON c.id = b.cohortid
                ORDER BY b.priority DESC, c.name ASC";

        return $DB->get_records_sql($sql);
    }

    /**
     * Get branding by ID with validation.
     *
     * @param int $id Branding record ID (must be positive)
     * @return object|null
     */
    public static function get_branding(int $id): ?object {
        global $DB;

        // Validate ID.
        if ($id <= 0) {
            self::debug_log("Invalid branding ID: {$id}");
            return null;
        }

        $record = $DB->get_record('local_cohortbranding', ['id' => $id]);
        return $record ?: null;
    }

    /**
     * Get branding by cohort ID with validation.
     *
     * @param int $cohortid Cohort ID (must be positive)
     * @return object|null
     */
    public static function get_branding_by_cohort(int $cohortid): ?object {
        global $DB;

        // Validate cohort ID.
        if ($cohortid <= 0) {
            self::debug_log("Invalid cohort ID: {$cohortid}");
            return null;
        }

        $record = $DB->get_record('local_cohortbranding', ['cohortid' => $cohortid]);
        return $record ?: null;
    }

    /**
     * Save branding settings with full validation.
     *
     * @param object $data Branding data
     * @return int The branding ID
     * @throws \moodle_exception If validation fails
     */
    public static function save_branding(object $data): int {
        global $DB;

        // Validate required fields.
        if (empty($data->cohortid) || $data->cohortid <= 0) {
            throw new \moodle_exception('invalidcohortid', 'local_cohortbranding');
        }

        // Validate and sanitise colors.
        if (!empty($data->primarycolor)) {
            $data->primarycolor = self::validate_hex_color($data->primarycolor);
        }
        if (!empty($data->secondarycolor)) {
            $data->secondarycolor = self::validate_hex_color($data->secondarycolor);
        }

        // Validate URLs.
        if (!empty($data->logourl)) {
            $data->logourl = self::validate_url($data->logourl);
        }
        if (!empty($data->fonturl)) {
            $data->fonturl = self::validate_font_url($data->fonturl);
        }

        // Sanitise font family.
        if (!empty($data->fontfamily)) {
            $data->fontfamily = self::validate_font_family($data->fontfamily);
        }

        // Ensure priority is within bounds.
        $data->priority = max(0, min(99999, (int)($data->priority ?? 0)));

        // Ensure enabled is boolean.
        $data->enabled = !empty($data->enabled) ? 1 : 0;

        $now = time();

        if (!empty($data->id) && $data->id > 0) {
            $data->timemodified = $now;
            $DB->update_record('local_cohortbranding', $data);
            $id = $data->id;
            self::debug_log("Updated branding ID {$id}");
        } else {
            $data->timecreated = $now;
            $data->timemodified = $now;
            $id = $DB->insert_record('local_cohortbranding', $data);
            self::debug_log("Created branding ID {$id}");
        }

        // Invalidate all user caches as cohort membership may vary.
        self::invalidate_cache();

        return $id;
    }

    /**
     * Delete branding by ID with validation.
     *
     * @param int $id Branding record ID
     * @return bool
     */
    public static function delete_branding(int $id): bool {
        global $DB;

        // Validate ID.
        if ($id <= 0) {
            self::debug_log("Invalid delete ID: {$id}");
            return false;
        }

        $result = $DB->delete_records('local_cohortbranding', ['id' => $id]);

        if ($result) {
            // Remove any uploaded logo for this branding record.
            get_file_storage()->delete_area_files(
                \context_system::instance()->id,
                'local_cohortbranding',
                self::LOGO_FILEAREA,
                $id
            );
            self::invalidate_cache();
            self::debug_log("Deleted branding ID {$id}");
        }

        return $result;
    }

    /**
     * Get cohorts that don't have branding configured.
     *
     * @return array Array of cohort records
     */
    public static function get_available_cohorts(): array {
        global $DB;

        $sql = "SELECT c.*
                FROM {cohort} c
                WHERE c.id NOT IN (
                    SELECT cohortid FROM {local_cohortbranding}
                )
                ORDER BY c.name ASC";

        return $DB->get_records_sql($sql);
    }

    /**
     * Validate hex color code.
     *
     * @param string $color Color to validate
     * @return string Valid hex color or empty string
     */
    public static function validate_hex_color(string $color): string {
        $color = trim($color);
        if (preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
            return strtoupper($color);
        }
        self::debug_log("Invalid hex color rejected: {$color}");
        return '';
    }

    /**
     * Validate URL for safety.
     *
     * @param string $url URL to validate
     * @return string Valid URL or empty string
     */
    public static function validate_url(string $url): string {
        $url = trim($url);
        $url = clean_param($url, PARAM_URL);

        // Only allow https URLs for security.
        if (!empty($url) && strpos($url, 'https://') === 0) {
            return $url;
        }

        // Also allow http for local development.
        if (!empty($url) && strpos($url, 'http://') === 0) {
            return $url;
        }

        self::debug_log("Invalid URL rejected: {$url}");
        return '';
    }

    /**
     * Validate font URL (only allow trusted sources).
     *
     * @param string $url Font URL to validate
     * @return string Valid font URL or empty string
     */
    public static function validate_font_url(string $url): string {
        $url = self::validate_url($url);

        if (empty($url)) {
            return '';
        }

        // Only allow trusted font sources.
        $alloweddomains = [
            'fonts.googleapis.com',
            'fonts.gstatic.com',
            'use.typekit.net',
            'fast.fonts.net',
        ];

        $host = parse_url($url, PHP_URL_HOST);
        foreach ($alloweddomains as $domain) {
            if ($host === $domain || substr($host, -strlen('.' . $domain)) === '.' . $domain) {
                return $url;
            }
        }

        self::debug_log("Untrusted font URL rejected: {$url}");
        return '';
    }

    /**
     * Validate font family name.
     *
     * @param string $fontfamily Font family to validate
     * @return string Valid font family or empty string
     */
    public static function validate_font_family(string $fontfamily): string {
        $fontfamily = trim($fontfamily);

        // Only allow alphanumeric, spaces, quotes.
        if (preg_match('/^[A-Za-z0-9\s\'",-]+$/', $fontfamily)) {
            return $fontfamily;
        }

        self::debug_log("Invalid font family rejected: {$fontfamily}");
        return '';
    }

    /**
     * Generate safe CSS for a branding record.
     * All CSS is scoped and validated.
     *
     * @param object $branding Branding record
     * @return string Safe CSS output
     */
    public static function generate_css(object $branding): string {
        $css = [];

        // CSS variables for plugins to consume.
        $cssvars = [];

        if (!empty($branding->primarycolor)) {
            $primary = self::validate_hex_color($branding->primarycolor);
            if ($primary) {
                $cssvars[] = "    --cohort-primary: {$primary};";
            }
        }

        if (!empty($branding->secondarycolor)) {
            $secondary = self::validate_hex_color($branding->secondarycolor);
            if ($secondary) {
                $cssvars[] = "    --cohort-secondary: {$secondary};";
            }
        }

        // Font: the stored family and URL were saved by the edit form but never output before 1.3.23.
        $fontfamily = !empty($branding->fontfamily) ? self::validate_font_family((string)$branding->fontfamily) : '';
        if ($fontfamily !== '') {
            $fonturl = !empty($branding->fonturl) ? self::validate_font_url((string)$branding->fonturl) : '';
            if ($fonturl !== '') {
                // The font import must come before every other rule in the stylesheet.
                array_unshift($css, "@import url('" . addslashes($fonturl) . "');");
            }
            $quoted = preg_match('/[\'",]/', $fontfamily) ? $fontfamily : '"' . $fontfamily . '"';
            $cssvars[] = "    --cohort-font: {$quoted}, system-ui, -apple-system, \"Segoe UI\", Roboto, Arial, sans-serif;";
        }

        if (!empty($cssvars)) {
            $css[] = ":root {";
            $css[] = implode("\n", $cssvars);
            $css[] = "}";
        }

        // Primary color styling.
        if (!empty($branding->primarycolor)) {
            $primary = self::validate_hex_color($branding->primarycolor);
            if ($primary) {
                $css[] = self::generate_primary_css($primary);
            }
        }

        // Secondary color styling.
        if (!empty($branding->secondarycolor)) {
            $secondary = self::validate_hex_color($branding->secondarycolor);
            if ($secondary) {
                $css[] = self::generate_secondary_css($secondary);
            }
        }

        // Logo replacement: uploaded file takes precedence over legacy/imported URL.
        $logourl = self::get_logo_url($branding);
        if ($logourl) {
            $css[] = self::generate_logo_css($logourl);
        }

        if ($fontfamily !== '') {
            $css[] = "/* Cohort Branding: Font */\nbody {\n    font-family: var(--cohort-font) !important;\n}";
        }

        return implode("\n\n", $css);
    }

    /**
     * Text colour that is readable on a background colour: white on dark colours, near-black on light ones.
     *
     * Uses WCAG relative luminance, so text on a cohort's buttons always contrasts with the button.
     *
     * @param string $color Validated hex color (#rgb or #rrggbb)
     * @return string '#ffffff' or '#111827'
     */
    public static function contrast_text(string $color): string {
        $hex = ltrim($color, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (!preg_match('/^[0-9a-f]{6}$/i', $hex)) {
            return '#ffffff';
        }
        $lum = 0;
        foreach ([0.2126, 0.7152, 0.0722] as $i => $weight) {
            $c = hexdec(substr($hex, $i * 2, 2)) / 255;
            $c = $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
            $lum += $weight * $c;
        }
        // White text wins when its contrast ratio beats near-black's (#111827, luminance about 0.0086).
        return (1.05 / ($lum + 0.05)) >= (($lum + 0.05) / 0.0586) ? '#ffffff' : '#111827';
    }

    /**
     * Generate CSS for primary color.
     *
     * @param string $color Validated hex color
     * @return string CSS rules
     */
    private static function generate_primary_css(string $color): string {
        $text = self::contrast_text($color);
        return "
/* Cohort Branding: Primary color */
nav#header,
nav#header.fixed-top {
    background-color: {$color} !important;
}

.btn-primary {
    background-color: {$color} !important;
    border-color: {$color} !important;
    color: {$text} !important;
    --bs-btn-color: {$text};
    --bs-btn-hover-color: {$text};
    --bs-btn-active-color: {$text};
    --bs-btn-disabled-color: {$text};
}

.btn-primary:hover,
.btn-primary:focus,
.btn-primary:active {
    background-color: {$color} !important;
    border-color: {$color} !important;
    color: {$text} !important;
    filter: brightness(0.9);
}

.primary-navigation .nav-link,
.primary-navigation .dropdown-toggle,
#page-wrapper nav.navbar .nav-link,
#page-wrapper nav.navbar .dropdown-toggle {
    color: {$color} !important;
}";
    }

    /**
     * Generate CSS for secondary color.
     *
     * @param string $color Validated hex color
     * @return string CSS rules
     */
    private static function generate_secondary_css(string $color): string {
        $text = self::contrast_text($color);
        return "
/* Cohort Branding: Secondary color */
/* Only target page content headings, not admin tables/menus */
#page-content h1,
#page-content h2,
#page-content h3,
#page-content h4,
#page-content h5,
#page-content h6,
#region-main h1,
#region-main h2,
#region-main h3,
#region-main h4,
#region-main h5,
#region-main h6,
.course-content h1,
.course-content h2,
.course-content h3,
.course-content h4,
.course-content h5,
.course-content h6 {
    color: {$color} !important;
}

.btn-secondary {
    background-color: {$color} !important;
    border-color: {$color} !important;
    color: {$text} !important;
    --bs-btn-color: {$text};
    --bs-btn-hover-color: {$text};
    --bs-btn-active-color: {$text};
    --bs-btn-disabled-color: {$text};
}

.btn-secondary:hover,
.btn-secondary:focus,
.btn-secondary:active {
    background-color: {$color} !important;
    border-color: {$color} !important;
    color: {$text} !important;
    filter: brightness(0.9);
}

.primary-navigation .nav-link:hover,
.primary-navigation .nav-link:focus,
.primary-navigation .dropdown-toggle:hover,
.primary-navigation .dropdown-toggle:focus,
#page-wrapper nav.navbar .nav-link:hover,
#page-wrapper nav.navbar .nav-link:focus,
#page-wrapper nav.navbar .dropdown-toggle:hover,
#page-wrapper nav.navbar .dropdown-toggle:focus {
    color: {$color} !important;
}

.primary-navigation .dropdown-item:hover,
.primary-navigation .dropdown-item:focus,
.primary-navigation .dropdown-menu .dropdown-item:hover,
.primary-navigation .dropdown-menu .dropdown-item:focus {
    background-color: {$color} !important;
    color: #fff !important;
}";
    }

    /**
     * File manager options for the logo upload.
     *
     * @return array
     */
    public static function logo_filemanager_options(): array {
        global $CFG;
        require_once($CFG->dirroot . '/repository/lib.php');
        return [
            'subdirs' => 0,
            'maxfiles' => 1,
            'maxbytes' => get_max_upload_file_size($CFG->maxbytes),
            'accepted_types' => ['.png', '.jpg', '.jpeg', '.gif', '.svg', '.webp', '.ico'],
            'return_types' => FILE_INTERNAL,
        ];
    }

    /**
     * Get the uploaded logo file for a branding record, if any.
     *
     * @param int $brandingid Branding record ID
     * @return \stored_file|null
     */
    public static function get_logo_file(int $brandingid): ?\stored_file {
        if ($brandingid <= 0) {
            return null;
        }
        $files = get_file_storage()->get_area_files(
            \context_system::instance()->id,
            'local_cohortbranding',
            self::LOGO_FILEAREA,
            $brandingid,
            'sortorder, itemid, filepath, filename',
            false
        );
        return $files ? reset($files) : null;
    }

    /**
     * Download a remote logo and store it as the uploaded logo for a branding record.
     *
     * Uses Moodle's curl wrapper so site proxy settings and the
     * "cURL blocked hosts / allowed ports" security settings apply.
     *
     * @param int $brandingid Branding record ID
     * @param string $url Remote logo URL
     * @return string Empty string on success, otherwise an error message
     */
    public static function store_logo_from_url(int $brandingid, string $url): string {
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');

        $url = self::validate_url($url);
        if ($brandingid <= 0 || $url === '') {
            return 'invalid logo URL';
        }

        $curl = new \curl();
        $curl->setopt([
            'CURLOPT_TIMEOUT' => 20,
            'CURLOPT_CONNECTTIMEOUT' => 10,
            'CURLOPT_FOLLOWLOCATION' => true,
            'CURLOPT_MAXREDIRS' => 5,
            'CURLOPT_USERAGENT' => 'Mozilla/5.0 (Moodle; local_cohortbranding logo import)',
        ]);
        $content = $curl->get($url);
        $info = $curl->get_info();
        $httpcode = (int)($info['http_code'] ?? 0);

        if ($curl->error) {
            // Includes Moodle's own refusal when the host is in "cURL blocked hosts".
            return 'download failed: ' . $curl->error;
        }
        if ($curl->get_errno() || $content === false || $content === '') {
            return 'download failed';
        }
        if ($httpcode < 200 || $httpcode >= 300) {
            return "download failed (HTTP {$httpcode})";
        }
        if (strlen($content) > self::LOGO_MAX_DOWNLOAD_BYTES) {
            return 'file too large';
        }

        $ext = self::detect_logo_extension($content);
        if ($ext === '') {
            return 'not a supported image';
        }
        if ($ext === 'svg' && !self::is_safe_svg($content)) {
            return 'SVG contains scripts or external content';
        }

        $fs = get_file_storage();
        $contextid = \context_system::instance()->id;
        $fs->delete_area_files($contextid, 'local_cohortbranding', self::LOGO_FILEAREA, $brandingid);
        $fs->create_file_from_string([
            'contextid' => $contextid,
            'component' => 'local_cohortbranding',
            'filearea' => self::LOGO_FILEAREA,
            'itemid' => $brandingid,
            'filepath' => '/',
            'filename' => 'logo.' . $ext,
            'source' => $url,
        ], $content);

        return '';
    }

    /**
     * Work out the image type from file content (never trust the remote extension/MIME).
     *
     * @param string $content File content
     * @return string Extension, or empty string if not a supported image
     */
    private static function detect_logo_extension(string $content): string {
        $head = ltrim(substr($content, 0, 1024));
        if (preg_match('/^(<\?xml[^>]*>\s*)?(<!--.*?-->\s*)*(<!DOCTYPE svg[^>]*>\s*)?<svg[\s>]/is', $head)) {
            return 'svg';
        }
        if (strncmp($content, "\x00\x00\x01\x00", 4) === 0) {
            return 'ico';
        }
        $imginfo = @getimagesizefromstring($content);
        if (!$imginfo) {
            return '';
        }
        switch ($imginfo[2]) {
            case IMAGETYPE_PNG:
                return 'png';
            case IMAGETYPE_JPEG:
                return 'jpg';
            case IMAGETYPE_GIF:
                return 'gif';
            case IMAGETYPE_WEBP:
                return 'webp';
            case IMAGETYPE_ICO:
                return 'ico';
        }
        return '';
    }

    /**
     * Reject SVGs that could run script when served from this site.
     *
     * @param string $svg SVG markup
     * @return bool
     */
    private static function is_safe_svg(string $svg): bool {
        $patterns = [
            '/<script/i',
            '/<foreignObject/i',
            '/\son[a-z]+\s*=/i',
            '/javascript:/i',
            '/<!ENTITY/i',
            '/xlink:href\s*=\s*["\']\s*(?!#|data:image\/)/i',
            '/\shref\s*=\s*["\']\s*(?!#|data:image\/)/i',
        ];
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $svg)) {
                return false;
            }
        }
        return true;
    }

    /**
     * URL of the branding stylesheet for a branding record.
     *
     * The URL carries a revision made from the branding and its logo, so a saved change reaches
     * the browser on the next page load instead of after its 5-minute stylesheet cache.
     *
     * @param object $branding Branding record
     * @return \moodle_url
     */
    public static function css_url(object $branding): \moodle_url {
        $rev = (int)($branding->timemodified ?? 0);
        if (!empty($branding->id)) {
            $file = self::get_logo_file((int)$branding->id);
            if ($file) {
                $rev = max($rev, (int)$file->get_timemodified());
            }
        }
        return new \moodle_url('/local/cohortbranding/cohortcss.php', [
            'b' => (int)($branding->id ?? 0),
            'rev' => $rev,
        ]);
    }

    /**
     * Resolve the logo URL for a branding record.
     * An uploaded file wins; otherwise falls back to the stored logourl (e.g. from CSV import).
     *
     * @param object $branding Branding record
     * @return string Logo URL or empty string
     */
    public static function get_logo_url(object $branding): string {
        if (!empty($branding->id)) {
            $file = self::get_logo_file((int)$branding->id);
            if ($file) {
                $url = \moodle_url::make_pluginfile_url(
                    $file->get_contextid(),
                    $file->get_component(),
                    $file->get_filearea(),
                    $file->get_itemid(),
                    $file->get_filepath(),
                    $file->get_filename()
                );
                // Cache-bust when the logo is replaced.
                $url->param('rev', $file->get_timemodified());
                return $url->out(false);
            }
        }
        if (!empty($branding->logourl)) {
            return self::validate_url($branding->logourl);
        }
        return '';
    }

    /**
     * Generate CSS for logo replacement.
     *
     * @param string $logourl Validated logo URL
     * @return string CSS rules
     */
    private static function generate_logo_css(string $logourl): string {
        // Escape for CSS.
        $escaped = addslashes($logourl);
        return "
/* Cohort Branding: Custom logo */
.navbar-brand img,
.logo img {
    content: url('{$escaped}');
    max-height: 50px;
}";
    }

    /**
     * Log debug message if debugging is enabled.
     * Debug logging support.
     *
     * @param string $message Debug message
     */
    public static function debug_log(string $message): void {
        // Only when diagnostic messages are switched on and the site is in developer debugging mode.
        if (get_config('local_cohortbranding', 'debuglog') && debugging('', DEBUG_DEVELOPER)) {
            debugging('[local_cohortbranding] ' . $message, DEBUG_DEVELOPER);
        }
    }

    /**
     * Check if current user has manage capability.
     * Centralised capability check.
     *
     * @return bool
     */
    public static function can_manage(): bool {
        return has_capability('local/cohortbranding:manage', \context_system::instance());
    }

    /**
     * Require manage capability or throw exception.
     * Guard clause pattern.
     *
     * @throws \required_capability_exception
     */
    public static function require_manage(): void {
        require_capability('local/cohortbranding:manage', \context_system::instance());
    }
}
