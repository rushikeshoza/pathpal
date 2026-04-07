<?php declare(strict_types=1);

namespace Tests\Unit\Support\Workplace;

use App\Support\Workplace\WorkplaceServiceContentBodyLinkRule;
use Tests\TestCase;

class WorkplaceServiceContentBodyLinkRuleTest extends TestCase
{
    public function test_accepts_empty_html(): void
    {
        $this->assertNull(WorkplaceServiceContentBodyLinkRule::validate(''));
    }

    public function test_accepts_paragraph_without_links(): void
    {
        $this->assertNull(WorkplaceServiceContentBodyLinkRule::validate('<p>Hello world</p>'));
    }

    public function test_accepts_https_and_http_links(): void
    {
        $html = '<p><a href="https://example.com/a">A</a><a href="http://example.org/b">B</a></p>';
        $this->assertNull(WorkplaceServiceContentBodyLinkRule::validate($html));
    }

    public function test_accepts_fragment_only_href(): void
    {
        $this->assertNull(WorkplaceServiceContentBodyLinkRule::validate('<p><a href="#section">Jump</a></p>'));
    }

    public function test_accepts_mailto_with_valid_email(): void
    {
        $this->assertNull(WorkplaceServiceContentBodyLinkRule::validate(
            '<p><a href="mailto:user@example.com">Mail</a></p>'
        ));
    }

    public function test_rejects_javascript_protocol(): void
    {
        $msg = WorkplaceServiceContentBodyLinkRule::validate('<p><a href="javascript:void(0)">x</a></p>');
        $this->assertNotNull($msg);
        $this->assertStringContainsStringIgnoringCase('http', $msg);
    }

    public function test_rejects_bare_domain_href(): void
    {
        $msg = WorkplaceServiceContentBodyLinkRule::validate('<p><a href="example.com">x</a></p>');
        $this->assertNotNull($msg);
        $this->assertStringContainsStringIgnoringCase('full URL', $msg);
    }

    public function test_rejects_relative_path_href(): void
    {
        $msg = WorkplaceServiceContentBodyLinkRule::validate('<p><a href="/some/path">x</a></p>');
        $this->assertNotNull($msg);
        $this->assertStringContainsStringIgnoringCase('http', $msg);
    }

    public function test_rejects_invalid_https_url(): void
    {
        $msg = WorkplaceServiceContentBodyLinkRule::validate('<p><a href="https://">x</a></p>');
        $this->assertNotNull($msg);
        $this->assertStringContainsStringIgnoringCase('valid URL', $msg);
    }
}
