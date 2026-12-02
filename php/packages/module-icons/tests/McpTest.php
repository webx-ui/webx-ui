<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests;

use PHPUnit\Framework\Attributes\Test;
use WebxUi\Auth\Access\DefaultRoles;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\SiteIconFiles;
use WebxUi\Mcp\McpResource;
use WebxUi\Mcp\Registry\ToolRegistry;

/**
 * The icons by an agent's door (SITE_ICONS §8): one list of what `<x-theme::icon>` draws, and the
 * site's own icons added, changed and deleted through the white list — every refusal with its
 * reason, every write with a dry run that writes nothing, not even the sprite.
 */
final class McpTest extends AgentTestCase
{
    #[Test]
    public function the_tools_are_the_sections_by_name_scope_and_permission(): void
    {
        $registry = $this->app->make(ToolRegistry::class);
        $tools = [];

        foreach ($registry->toolsOf('icons') as $tool) {
            $tools[$tool->fullName()] = [$tool->scope(), $tool->permissions(), $tool->tool->mutating];
        }

        $this->assertSame(
            ['icons_list', 'icons_get', 'icons_create', 'icons_update', 'icons_delete', 'icons_usage'],
            array_keys($tools),
        );

        foreach (['icons_list', 'icons_get', 'icons_usage'] as $read) {
            // Reading is for whoever may manage too.
            $this->assertSame(['icons:read', ['icons.view', 'icons.manage'], false], $tools[$read], $read);
        }

        foreach (['icons_create', 'icons_update', 'icons_delete'] as $write) {
            $this->assertSame(['icons:write', ['icons.manage'], true], $tools[$write], $write);
            $this->assertArrayHasKey('dry_run', $registry->tool($write)->tool->inputSchema['properties']);
        }

        $uris = array_map(static fn (McpResource $resource): string => $resource->uri, $registry->resources());
        $this->assertContains('icons://rules', $uris);
    }

    #[Test]
    public function the_rules_say_the_limits_of_this_site(): void
    {
        $this->app['config']->set('webx-icons.limits.icons', 7);

        $resource = null;

        foreach ($this->app->make(ToolRegistry::class)->resources() as $one) {
            if ($one->uri === 'icons://rules') {
                $resource = $one;
            }
        }

        $this->assertInstanceOf(McpResource::class, $resource);
        $rules = ($resource->handler)();

        $this->assertSame(7, $rules['limits']['icons']);
        $this->assertSame(65536, $rules['limits']['input_bytes']);
        $this->assertContains('path', $rules['markup']['kept_elements']);
        $this->assertNotContains('script', $rules['markup']['kept_elements']);
        $this->assertGreaterThan(0, $rules['counts']['theme']);
    }

    #[Test]
    public function the_roles_and_the_permissions(): void
    {
        $definitions = $this->app->make(DefaultRoles::class)->definitions();

        $this->assertContains('icons.view', $definitions['editor']);
        $this->assertContains('icons.manage', $definitions['editor']);
        $this->assertContains('icons.manage', $definitions['developer']);
        $this->assertContains('icons.view', $definitions['seo']);
        $this->assertNotContains('icons.manage', $definitions['seo']);

        $nobody = $this->admin(super: false, permissions: ['pages.view']);
        $this->agent('icons_list', [], $nobody)->assertHasErrors(['[icons.view]']);

        $reader = $this->admin(super: false, permissions: ['icons.view']);
        $this->agent('icons_list', [], $reader)->assertOk();
        $this->agent('icons_create', ['name' => 'deck', 'svg' => self::DECK], $reader)->assertHasErrors(['[icons.manage]']);

        $manager = $this->admin(super: false, permissions: ['icons.view', 'icons.manage']);
        $this->agent('icons_create', ['name' => 'deck', 'svg' => self::DECK], $manager)->assertOk();
    }

    #[Test]
    public function an_icon_is_created_cleaned_and_drawn_from_a_new_sprite(): void
    {
        $admin = $this->admin();
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" onload="alert(1)"><script>alert(1)</script><path fill="#000" d="M3 8h18v3H3z"/></svg>';

        $created = $this->content($this->agent('icons_create', [
            'name' => 'deck',
            'svg' => $svg,
            'source' => 'material-symbols:deck',
            'license' => 'Apache-2.0',
        ], $admin));

        $this->assertSame('deck', $created['icon']['name']);
        $this->assertSame('site', $created['icon']['group']);
        $this->assertSame('0 0 24 24', $created['icon']['view_box']);
        $this->assertSame('material-symbols:deck', $created['icon']['source']);
        $this->assertSame('Apache-2.0', $created['icon']['license']);
        $this->assertContains('<script>', $created['dropped']);
        $this->assertContains('onload', $created['dropped']);
        $this->assertSame(1, $created['recoloured']);
        $this->assertStringContainsString('currentColor', $created['icon']['svg']);
        $this->assertStringNotContainsString('script', $created['icon']['svg']);
        $this->assertSame(['id' => $admin->id, 'name' => $admin->name], $created['icon']['updated_by']);

        $icon = SiteIcon::query()->where('name', 'deck')->sole();
        $this->assertSame($admin->id, $icon->created_by);

        $manifest = $this->app->make(SiteIconFiles::class)->read();
        $this->assertNotNull($manifest);
        $this->assertSame(['deck' => 1], $manifest['icons']);
        $this->assertStringEndsWith((string) $manifest['url'], (string) $created['sprite']);

        // Without a source, the markup came from the agent.
        $plain = $this->content($this->agent('icons_create', ['name' => 'sofa', 'svg' => self::DECK]));
        $this->assertSame('mcp', $plain['icon']['source']);
    }

    #[Test]
    public function a_create_is_refused_with_its_reason(): void
    {
        $this->agent('icons_create', ['name' => 'deck', 'svg' => self::DECK])->assertOk();

        $refusals = [
            [['name' => 'Deck Icon', 'svg' => self::DECK], 'is not a name for an icon'],
            [['name' => str_repeat('a', 65), 'svg' => self::DECK], 'at most 64 characters'],
            [['name' => self::THEME_ICON, 'svg' => self::DECK], self::THEME_ICON.' is an icon of the theme — pick another name or use that one'],
            [['name' => 'deck', 'svg' => self::DECK], 'There is already an icon named deck'],
            [['name' => 'chair', 'svg' => ''], 'The SVG is empty'],
            [['name' => 'chair', 'svg' => '<html><body/></html>'], 'The SVG is not accepted'],
            [['name' => 'chair', 'svg' => '<!DOCTYPE svg [<!ENTITY x "y">]><svg viewBox="0 0 1 1">&x;</svg>'], 'entities'],
            [['name' => 'chair', 'svg' => '<svg><path d="M0 0h1"/></svg>'], 'no viewBox'],
            [['name' => 'chair', 'svg' => '<svg viewBox="0 0 24 24"><path fill="#e11d48" d="M0 0h1"/><path fill="#0ea5e9" d="M0 0h1"/></svg>'], 'pass keep_colors'],
            [['name' => 'chair', 'svg' => '<svg viewBox="0 0 24 24"><path d="'.str_repeat('M0 0h1', 12000).'"/></svg>'], 'too large for an icon'],
        ];

        foreach ($refusals as [$arguments, $reason]) {
            $this->agent('icons_create', $arguments)->assertHasErrors([$reason]);
        }

        $this->assertSame(['deck'], SiteIcon::query()->pluck('name')->all());

        // Kept on purpose, the colours stay.
        $logo = $this->content($this->agent('icons_create', [
            'name' => 'logo',
            'svg' => '<svg viewBox="0 0 24 24"><path fill="#e11d48" d="M0 0h1"/><path fill="#0ea5e9" d="M0 0h1"/></svg>',
            'keep_colors' => true,
        ]));
        $this->assertTrue($logo['icon']['multicolour']);
        $this->assertStringContainsString('#e11d48', $logo['icon']['svg']);
    }

    #[Test]
    public function a_site_keeps_no_more_icons_than_its_limit(): void
    {
        $this->app['config']->set('webx-icons.limits.icons', 1);

        $this->agent('icons_create', ['name' => 'deck', 'svg' => self::DECK])->assertOk();
        $this->agent('icons_create', ['name' => 'sofa', 'svg' => self::DECK])->assertHasErrors(['already has 1 icons, at most 1']);
    }

    #[Test]
    public function a_dry_run_writes_neither_the_row_nor_the_files(): void
    {
        $files = $this->app->make(SiteIconFiles::class);

        $would = $this->content($this->agent('icons_create', ['name' => 'deck', 'svg' => self::DECK, 'dry_run' => true]));

        $this->assertTrue($would['dry_run']);
        $this->assertNull($would['icon']['id']);
        $this->assertSame(2, $would['recoloured']);
        $this->assertSame(0, SiteIcon::query()->count());
        $this->assertNull($files->read());

        // And it is refused for the same reasons as the write.
        $this->agent('icons_create', ['name' => self::THEME_ICON, 'svg' => self::DECK, 'dry_run' => true])->assertHasErrors(['is an icon of the theme']);

        $this->agent('icons_create', ['name' => 'deck', 'svg' => self::DECK])->assertOk();
        $manifest = $files->read();

        $this->agent('icons_update', ['name' => 'deck', 'new_name' => 'table', 'dry_run' => true])->assertOk();
        $this->agent('icons_delete', ['name' => 'deck', 'dry_run' => true])->assertOk();

        $this->assertSame(['deck'], SiteIcon::query()->pluck('name')->all());
        $this->assertSame($manifest, $files->read());
    }

    #[Test]
    public function an_icon_is_changed_renamed_and_deleted(): void
    {
        $this->agent('icons_create', ['name' => 'deck', 'svg' => self::DECK, 'license' => 'MIT'])->assertOk();
        $first = $this->app->make(SiteIconFiles::class)->read();

        // The same markup again changes nothing.
        $same = $this->content($this->agent('icons_update', ['name' => 'deck', 'svg' => self::DECK]));
        $this->assertFalse($same['changed']);

        $changed = $this->content($this->agent('icons_update', [
            'name' => 'deck',
            'svg' => '<svg viewBox="0 0 20 20"><circle cx="10" cy="10" r="8"/></svg>',
            'license' => '',
        ]));
        $this->assertTrue($changed['changed']);
        $this->assertSame('0 0 20 20', $changed['icon']['view_box']);
        $this->assertNull($changed['icon']['license']);
        $this->assertNotSame($first['hash'] ?? null, $this->app->make(SiteIconFiles::class)->read()['hash'] ?? null);

        $renamed = $this->content($this->agent('icons_update', ['name' => 'deck', 'new_name' => 'table']));
        $this->assertSame('table', $renamed['icon']['name']);
        $this->assertSame(['table' => 1], $this->app->make(SiteIconFiles::class)->read()['icons'] ?? null);

        $this->agent('icons_update', ['name' => 'table'])->assertHasErrors(['Nothing to change']);
        $this->agent('icons_update', ['name' => 'table', 'new_name' => self::THEME_ICON])->assertHasErrors(['is an icon of the theme']);
        $this->agent('icons_update', ['name' => self::THEME_ICON, 'svg' => self::DECK])->assertHasErrors(['icons of the theme are files of the theme']);
        $this->agent('icons_update', ['name' => 'nothing', 'svg' => self::DECK])->assertHasErrors(['The site has no icon named nothing']);

        $this->agent('icons_delete', ['name' => self::THEME_ICON])->assertHasErrors(['icons of the theme are files of the theme']);

        $deleted = $this->content($this->agent('icons_delete', ['name' => 'table']));
        $this->assertTrue($deleted['deleted']);
        $this->assertSame([], $deleted['places']);
        $this->assertSame(0, SiteIcon::query()->count());
        $this->assertSame([], $this->app->make(SiteIconFiles::class)->read()['icons'] ?? null);
    }

    #[Test]
    public function the_list_is_the_theme_and_the_site_and_get_reads_either(): void
    {
        $this->agent('icons_create', ['name' => 'deck', 'svg' => self::DECK])->assertOk();
        // A name the theme took after the site had it: written past the writer, as an old row is.
        (new SiteIcon(['name' => self::THEME_ICON, 'svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M0 0h1"/></svg>', 'view_box' => '0 0 24 24']))->save();

        $all = $this->content($this->agent('icons_list'));
        $groups = array_count_values(array_column($all['icons'], 'group'));
        $this->assertSame(2, $groups['site']);
        $this->assertGreaterThan(10, $groups['theme']);
        $this->assertSame($all['total'], count($all['icons']));
        $this->assertNotNull($all['sprite']['site']);

        $site = $this->content($this->agent('icons_list', ['group' => 'site']));
        $this->assertSame(['calendar' => true, 'deck' => false], array_column($site['icons'], 'shadowed', 'name'));

        $found = $this->content($this->agent('icons_list', ['search' => 'dec', 'with_usage' => true]));
        $this->assertSame(['deck'], array_column($found['icons'], 'name'));
        $this->assertSame(0, $found['icons'][0]['usage_count']);

        $paged = $this->content($this->agent('icons_list', ['group' => 'theme', 'per_page' => 2, 'page' => 2]));
        $this->assertCount(2, $paged['icons']);
        $this->assertSame(2, $paged['page']);

        $deck = $this->content($this->agent('icons_get', ['name' => 'deck']));
        $this->assertSame('site', $deck['group']);
        $this->assertFalse($deck['shadowed']);
        $this->assertStringStartsWith('<svg', $deck['svg']);

        $theme = $this->content($this->agent('icons_get', ['name' => 'arrow-left']));
        $this->assertSame('theme', $theme['group']);
        $this->assertSame('webx-ui/theme-default', $theme['layer']);
        $this->assertStringStartsWith('<svg', $theme['svg']);

        $this->agent('icons_get', ['name' => 'nothing'])->assertHasErrors(['There is no icon named nothing']);
        $this->agent('icons_usage', [])->assertHasErrors(['Pass name, or names']);
        $this->agent('icons_usage', ['names' => array_map(static fn (int $i): string => "i{$i}", range(1, 51))])->assertHasErrors(['At most 50']);
        $this->assertSame(['usage' => ['deck' => []]], $this->content($this->agent('icons_usage', ['name' => 'deck'])));
    }
}
