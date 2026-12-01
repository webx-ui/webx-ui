<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests;

use PHPUnit\Framework\Attributes\Test;
use WebxUi\Admin\Testing\AssertsHelp;

/**
 * The section and the form of an icon are explained, field by field (WEBX_UI_PANEL_HELP.md §6).
 */
final class HelpCoverageTest extends TestCase
{
    use AssertsHelp;

    #[Test]
    public function every_screen_and_field_is_explained(): void
    {
        $this->assertScreensHaveHelp();
    }
}
