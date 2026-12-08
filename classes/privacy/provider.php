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
 * Cohort Branding - Privacy API
 *
 * @package    local_cohortbranding
 * @copyright  2025 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_cohortbranding\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;

/**
 * Privacy provider.
 *
 * The plugin stores no personal data: branding belongs to cohorts, not people. It does declare
 * the outside services involved: a web font chosen for a cohort is loaded by each member's browser
 * from the font provider, and the site's own LMS Labs Site ID is sent to lms-labs.com to check the unlock.
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Describe the outside services this plugin uses.
     *
     * @param collection $collection The collection to add to.
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_external_location_link('fontprovider', [
            'ipaddress' => 'privacy:metadata:fontprovider:ipaddress',
            'useragent' => 'privacy:metadata:fontprovider:useragent',
        ], 'privacy:metadata:fontprovider');
        $collection->add_external_location_link('lmslabs', [
            'siteid' => 'privacy:metadata:lmslabs:siteid',
        ], 'privacy:metadata:lmslabs');
        return $collection;
    }

    /**
     * No personal data is stored, so no contexts hold data for a user.
     *
     * @param int $userid The user ID.
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        return new contextlist();
    }

    /**
     * No personal data is stored, so no users are added.
     *
     * @param userlist $userlist The user list.
     */
    public static function get_users_in_context(userlist $userlist): void {
    }

    /**
     * Nothing to export.
     *
     * @param approved_contextlist $contextlist The approved contexts.
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
    }

    /**
     * Nothing to delete.
     *
     * @param \context $context The context.
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
    }

    /**
     * Nothing to delete.
     *
     * @param approved_contextlist $contextlist The approved contexts.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
    }

    /**
     * Nothing to delete.
     *
     * @param approved_userlist $userlist The approved users.
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
    }
}
