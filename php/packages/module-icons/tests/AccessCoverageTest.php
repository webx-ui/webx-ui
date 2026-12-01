<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests;

use PHPUnit\Framework\Attributes\Test;
use WebxUi\Auth\Testing\AssertsPermissions;

/**
 * Nothing of the icons is open to an administrator who holds no permission, and every permission
 * asked for is one a module declares (WEBX_UI_PERMISSIONS.md §15).
 */
final class AccessCoverageTest extends TestCase
{
    use AssertsPermissions;

    #[Test]
    public function every_route_and_tool_asks_for_a_declared_permission(): void
    {
        // No panel route yet: the section's screens come with stage I4 of SITE_ICONS, and their
        // routes are checked here from then on (assertPanelRoutesNeedPermission).
        $this->assertToolsNeedPermission('icons');
    }
}
