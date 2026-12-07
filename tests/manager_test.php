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
 * Cohort Branding - PHPUnit tests for manager class
 *
 * Automated tests for core functionality
 *
 * @package    local_cohortbranding
 * @copyright  2025 AI Grader
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_cohortbranding;

#[\PHPUnit\Framework\Attributes\CoversClass(manager::class)]
/**
 * Test cases for the manager class.
 *
 * @package    local_cohortbranding
 * @copyright  2025 AI Grader
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_cohortbranding\manager
 */
final class manager_test extends \advanced_testcase {
    /**
     * Set up before each test.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest(true);
    }

    /**
     * Test hex color validation with valid colors.
     */
    public function test_validate_hex_color_valid(): void {
        $this->assertEquals('#FF5500', manager::validate_hex_color('#ff5500'));
        $this->assertEquals('#000000', manager::validate_hex_color('#000000'));
        $this->assertEquals('#FFFFFF', manager::validate_hex_color('#ffffff'));
        $this->assertEquals('#123ABC', manager::validate_hex_color('#123abc'));
    }

    /**
     * Test hex color validation with invalid colors.
     */
    public function test_validate_hex_color_invalid(): void {
        $this->assertEquals('', manager::validate_hex_color(''));
        $this->assertEquals('', manager::validate_hex_color('red'));
        $this->assertEquals('', manager::validate_hex_color('#fff'));
        $this->assertEquals('', manager::validate_hex_color('#GGGGGG'));
        $this->assertEquals('', manager::validate_hex_color('FF5500'));
        $this->assertEquals('', manager::validate_hex_color('#FF550'));
        $this->assertEquals('', manager::validate_hex_color('<script>'));
    }

    /**
     * Test URL validation with valid URLs.
     */
    public function test_validate_url_valid(): void {
        $this->assertEquals(
            'https://example.com/logo.png',
            manager::validate_url('https://example.com/logo.png')
        );
        $this->assertEquals(
            'http://localhost/test.png',
            manager::validate_url('http://localhost/test.png')
        );
    }

    /**
     * Test URL validation with invalid URLs.
     */
    public function test_validate_url_invalid(): void {
        $this->assertEquals('', manager::validate_url(''));
        $this->assertEquals('', manager::validate_url('ftp://example.com/file'));
        $this->assertEquals('', manager::validate_url('javascript:alert(1)'));
        $this->assertEquals('', manager::validate_url('data:text/html,<script>'));
    }

    /**
     * Test font URL validation allows only trusted sources.
     */
    public function test_validate_font_url_trusted(): void {
        $googleurl = 'https://fonts.googleapis.com/css2?family=Inter&display=swap';
        $this->assertEquals($googleurl, manager::validate_font_url($googleurl));

        $typekiturl = 'https://use.typekit.net/abc123.css';
        $this->assertEquals($typekiturl, manager::validate_font_url($typekiturl));
    }

    /**
     * Test font URL validation rejects untrusted sources.
     */
    public function test_validate_font_url_untrusted(): void {
        $this->assertEquals('', manager::validate_font_url('https://evil.com/malicious.css'));
        $this->assertEquals('', manager::validate_font_url('https://fonts.evil.com/font.css'));
    }

    /**
     * Test font family validation.
     */
    public function test_validate_font_family(): void {
        $this->assertEquals('Inter', manager::validate_font_family('Inter'));
        $this->assertEquals('Open Sans', manager::validate_font_family('Open Sans'));
        $this->assertEquals("'Roboto', sans-serif", manager::validate_font_family("'Roboto', sans-serif"));

        // Reject dangerous characters.
        $this->assertEquals('', manager::validate_font_family('font; @import'));
        $this->assertEquals('', manager::validate_font_family('font<script>'));
    }

    /**
     * Test get_user_branding with invalid user ID.
     */
    public function test_get_user_branding_invalid_userid(): void {
        $this->assertNull(manager::get_user_branding(0));
        $this->assertNull(manager::get_user_branding(-1));
    }

    /**
     * Test get_branding with invalid ID.
     */
    public function test_get_branding_invalid_id(): void {
        $this->assertNull(manager::get_branding(0));
        $this->assertNull(manager::get_branding(-1));
    }

    /**
     * Test save_branding validates cohort ID.
     */
    public function test_save_branding_requires_cohortid(): void {
        $this->expectException(\moodle_exception::class);

        $data = new \stdClass();
        $data->cohortid = 0;
        manager::save_branding($data);
    }

    /**
     * Test save_branding sanitises colors.
     */
    public function test_save_branding_sanitises_colors(): void {
        global $DB;

        // Create a cohort first.
        $cohort = $this->getDataGenerator()->create_cohort();

        $data = new \stdClass();
        $data->cohortid = $cohort->id;
        $data->primarycolor = 'invalid';
        $data->secondarycolor = '#FF5500';
        $data->enabled = 1;

        $id = manager::save_branding($data);

        $record = $DB->get_record('local_cohortbranding', ['id' => $id]);
        $this->assertEquals('', $record->primarycolor); // Invalid was rejected.
        $this->assertEquals('#FF5500', $record->secondarycolor);
    }

    /**
     * Test delete_branding with invalid ID.
     */
    public function test_delete_branding_invalid_id(): void {
        $this->assertFalse(manager::delete_branding(0));
        $this->assertFalse(manager::delete_branding(-1));
    }

    /**
     * Test generate_css produces safe output.
     */
    public function test_generate_css_safe_output(): void {
        $branding = new \stdClass();
        $branding->primarycolor = '#FF5500';
        $branding->secondarycolor = '#333333';
        $branding->logourl = 'https://example.com/logo.png';

        $css = manager::generate_css($branding);

        $this->assertStringContainsString('--cohort-primary: #FF5500', $css);
        $this->assertStringContainsString('--cohort-secondary: #333333', $css);
        $this->assertStringContainsString('Cohort Branding:', $css);
    }

    /**
     * Test generate_css rejects invalid data.
     */
    public function test_generate_css_rejects_invalid(): void {
        $branding = new \stdClass();
        $branding->primarycolor = '<script>alert(1)</script>';
        $branding->logourl = 'javascript:alert(1)';

        $css = manager::generate_css($branding);

        $this->assertStringNotContainsString('script', $css);
        $this->assertStringNotContainsString('javascript', $css);
    }

    /**
     * Test cache invalidation.
     */
    public function test_cache_invalidation(): void {
        // This test verifies cache methods don't throw exceptions.
        manager::invalidate_cache(1);
        manager::invalidate_cache(null);

        $this->assertTrue(true); // If we get here, no exceptions were thrown.
    }

    /**
     * Branded buttons get readable text: white on dark colours, near-black on light ones.
     */
    public function test_contrast_text(): void {
        $this->assertSame('#ffffff', manager::contrast_text('#1e3a5f'));
        $this->assertSame('#ffffff', manager::contrast_text('#0f766e'));
        $this->assertSame('#ffffff', manager::contrast_text('#000'));
        $this->assertSame('#111827', manager::contrast_text('#ffffff'));
        $this->assertSame('#111827', manager::contrast_text('#facc15'));
        $this->assertSame('#111827', manager::contrast_text('#a7f3d0'));
        $css = manager::generate_css((object) ['primarycolor' => '#0f766e', 'secondarycolor' => '#fde68a']);
        $this->assertStringContainsString('--bs-btn-hover-color: #ffffff', $css);
        $this->assertStringContainsString('--bs-btn-hover-color: #111827', $css);
    }

    /**
     * Without Client Portal, the highest priority branding wins.
     */
    public function test_highest_priority_branding_wins(): void {
        global $CFG;
        require_once($CFG->dirroot . '/cohort/lib.php');
        $gen = $this->getDataGenerator();
        $low = $gen->create_cohort();
        $high = $gen->create_cohort();
        manager::save_branding((object)['cohortid' => $low->id, 'enabled' => 1, 'priority' => 1, 'primarycolor' => '#111111']);
        manager::save_branding((object)['cohortid' => $high->id, 'enabled' => 1, 'priority' => 5, 'primarycolor' => '#222222']);
        $user = $gen->create_user();
        cohort_add_member($low->id, $user->id);
        cohort_add_member($high->id, $user->id);
        manager::invalidate_cache((int)$user->id);
        $this->assertSame((int)$high->id, (int)manager::get_user_branding((int)$user->id)->cohortid);
    }

    /**
     * With Client Portal 2.1, a person in several clients gets their main organisation's branding.
     */
    public function test_main_organisation_branding_wins(): void {
        global $CFG;
        if (!class_exists('\\local_clientportal\\people')) {
            $this->markTestSkipped('Client Portal 2.1 is not installed.');
        }
        require_once($CFG->dirroot . '/cohort/lib.php');
        $this->setAdminUser();
        $client = fn(string $name) => \local_clientportal\manager::save_client((object)[
            'name' => $name,
            'cohortid' => 0,
            'active' => 1,
            'billing' => 0,
            'ratecredit' => 0,
            'ratelearner' => 0,
            'rateenrol' => 0,
        ]);
        $a = $client('Alpha');
        $b = $client('Bravo');
        $cohorta = (int)\local_clientportal\manager::get_client($a)->cohortid;
        $cohortb = (int)\local_clientportal\manager::get_client($b)->cohortid;
        manager::save_branding((object)['cohortid' => $cohorta, 'enabled' => 1, 'priority' => 1, 'primarycolor' => '#111111']);
        manager::save_branding((object)['cohortid' => $cohortb, 'enabled' => 1, 'priority' => 9, 'primarycolor' => '#222222']);
        $user = $this->getDataGenerator()->create_user();
        cohort_add_member($cohorta, $user->id);
        cohort_add_member($cohortb, $user->id);
        // Alpha was joined first, so it is the main organisation, even with the lower priority.
        manager::invalidate_cache((int)$user->id);
        $this->assertSame($cohorta, (int)manager::get_user_branding((int)$user->id)->cohortid);
        \local_clientportal\people::set_main_client((int)$user->id, $b);
        $this->assertSame($cohortb, (int)manager::get_user_branding((int)$user->id)->cohortid);
    }

    /**
     * An uploaded logo is used instead of the stored URL, and is removed with the branding.
     */
    public function test_uploaded_logo_wins_and_is_deleted(): void {
        $cohort = $this->getDataGenerator()->create_cohort();
        $id = manager::save_branding((object)[
            'cohortid' => $cohort->id,
            'enabled' => 1,
            'logourl' => 'https://example.com/old.png',
        ]);
        $branding = manager::get_branding($id);
        $this->assertSame('https://example.com/old.png', manager::get_logo_url($branding));

        $fs = get_file_storage();
        $syscontext = \context_system::instance();
        $fs->create_file_from_string([
            'contextid' => $syscontext->id,
            'component' => 'local_cohortbranding',
            'filearea' => manager::LOGO_FILEAREA,
            'itemid' => $id,
            'filepath' => '/',
            'filename' => 'logo.png',
        ], 'png');
        $url = manager::get_logo_url($branding);
        $expected = '/pluginfile.php/' . $syscontext->id . '/local_cohortbranding/logo/' . $id . '/logo.png';
        $this->assertStringContainsString($expected, $url);
        $this->assertStringContainsString('content: url(', manager::generate_css($branding));

        manager::delete_branding($id);
        $this->assertNull(manager::get_logo_file($id));
    }

    /**
     * Logo downloads refuse anything that is not a supported image, and unsafe SVGs.
     */
    public function test_logo_content_checks(): void {
        $detect = new \ReflectionMethod(manager::class, 'detect_logo_extension');
        $safe = new \ReflectionMethod(manager::class, 'is_safe_svg');
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');
        $this->assertSame('png', $detect->invoke(null, $png));
        $this->assertSame('svg', $detect->invoke(null, '<?xml version="1.0"?><svg xmlns="http://www.w3.org/2000/svg"></svg>'));
        $this->assertSame('', $detect->invoke(null, '<html><body>Not found</body></html>'));
        $this->assertTrue($safe->invoke(null, '<svg xmlns="http://www.w3.org/2000/svg"><rect fill="red"/></svg>'));
        $this->assertFalse($safe->invoke(null, '<svg onload="alert(1)"></svg>'));
        $this->assertFalse($safe->invoke(null, '<svg><script>alert(1)</script></svg>'));
        $this->assertFalse($safe->invoke(null, '<svg><image href="https://evil.example/x.png"/></svg>'));
    }

    /**
     * The stylesheet address changes when the branding is saved, so browsers pick up changes at once.
     */
    public function test_css_url_changes_with_branding(): void {
        $this->resetAfterTest();
        $cohort = $this->getDataGenerator()->create_cohort();
        $id = manager::save_branding((object)['cohortid' => $cohort->id, 'primarycolor' => '#112233', 'enabled' => 1]);
        $branding = manager::get_branding($id);
        $first = manager::css_url($branding)->out(false);
        $this->assertStringContainsString('/local/cohortbranding/cohortcss.php', $first);
        $this->assertStringContainsString('b=' . $id, $first);

        $branding->timemodified += 10;
        $this->assertNotSame($first, manager::css_url($branding)->out(false));
    }
}
