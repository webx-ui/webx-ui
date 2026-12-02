<?php

declare(strict_types=1);

namespace WebxUi\Icons\Panel;

use WebxUi\Admin\AbstractModule;
use WebxUi\Admin\Contracts\HasDefaultRoles;
use WebxUi\Icons\Mcp\IconsResources;
use WebxUi\Icons\Mcp\IconsTools;
use WebxUi\Mcp\Contracts\ProvidesMcpTools;
use WebxUi\Mcp\McpResource;
use WebxUi\Mcp\ProvidesMcpDefaults;
use WebxUi\Mcp\Tool;

/**
 * The section "Icons" (SITE_ICONS §9–§10): the site's own icons beside the theme's.
 *
 * Two permissions: `icons.view` reads the list, an icon, where it stands and the rules;
 * `icons.manage` adds, changes, renames and deletes. Picking an icon in a field asks for neither,
 * as picking one of the theme's never did. An icon is content like a picture of the library, so
 * the editor manages them (decision 10); the SEO specialist only reads.
 *
 * To an agent it is six tools `icons_*` behind `icons:read` and `icons:write`, and
 * `icons://rules` to read before a write.
 */
final class IconsModule extends AbstractModule implements HasDefaultRoles, ProvidesMcpTools
{
    use ProvidesMcpDefaults;

    public const string ID = 'icons';

    public const string VIEW = 'icons.view';

    public const string MANAGE = 'icons.manage';

    public function __construct(
        private readonly IconsTools $tools,
        private readonly IconsResources $resources,
    ) {}

    public function id(): string
    {
        return self::ID;
    }

    public function title(): string
    {
        return (string) __('webx-icons::module.title');
    }

    public function icon(): string
    {
        return 'star';
    }

    /** Beside the media library. */
    public function order(): int
    {
        return 510;
    }

    public function group(): string
    {
        return 'system';
    }

    /**
     * @return list<string>
     */
    public function permissions(): array
    {
        return [self::VIEW, self::MANAGE];
    }

    /**
     * @return array<string, list<string>>
     */
    public function defaultRoles(): array
    {
        return [
            'editor' => [self::VIEW, self::MANAGE],
            'developer' => [self::VIEW, self::MANAGE],
            'seo' => [self::VIEW],
        ];
    }

    /**
     * @return list<Tool>
     */
    public function mcpTools(): array
    {
        return $this->tools->all();
    }

    /**
     * @return list<McpResource>
     */
    public function mcpResources(): array
    {
        return $this->resources->all();
    }
}
