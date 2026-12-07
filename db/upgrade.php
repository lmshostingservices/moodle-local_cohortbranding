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
 * local_cohortbranding file.
 *
 * @package    local_cohortbranding
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade the plugin.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_cohortbranding_upgrade($oldversion) {
    if ($oldversion < 2026072300) {
        upgrade_plugin_savepoint(true, 2026072300, 'local', 'cohortbranding');
    }

    if ($oldversion < 2026120700) {
        // Logo uploads (added in 1.3.21) were dropped from 1.3.22 to 1.4.3 and are back now.
        // Files uploaded under 1.3.21 are still in the file area and will show again.
        // Where an admin has since set a logo URL (record changed after the file was stored),
        // the URL is the newer choice, so remove the stale file rather than let it win.
        global $DB;
        $fs = get_file_storage();
        $contextid = context_system::instance()->id;
        $records = $DB->get_records_select(
            'local_cohortbranding',
            "logourl IS NOT NULL AND logourl <> ''",
            null,
            '',
            'id, timemodified'
        );
        foreach ($records as $record) {
            $files = $fs->get_area_files($contextid, 'local_cohortbranding', 'logo', $record->id, 'id', false);
            foreach ($files as $file) {
                if ($file->get_timemodified() < $record->timemodified) {
                    $file->delete();
                }
            }
        }
        upgrade_plugin_savepoint(true, 2026120700, 'local', 'cohortbranding');
    }
    return true;
}
