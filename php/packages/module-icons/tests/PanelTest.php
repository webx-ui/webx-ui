<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests;

use PHPUnit\Framework\Attributes\Test;
use WebxUi\Admin\Facades\Screens;
use WebxUi\Admin\Testing\CountsQueries;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\SiteIconManifest;
use WebxUi\Icons\Usage\IconPlace;
use WebxUi\Icons\Usage\IconUsage;
use WebxUi\Icons\Usage\IconUsageSource;

/**
 * The section "Icons" of the panel (SITE_ICONS §9): the list of the theme's and the site's icons,
 * the form of one, the preview of what the white list leaves, the places, the refusals under their
 * fields — and the picker of a block's field that offers the site's icons beside the theme's.
 */
final class PanelTest extends AgentTestCase
{
    use CountsQueries;

    private const string API = '/api/cms/icons';

    private const string LOGO = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="#ff0000" d="M0 0h12v12H0z"/><path fill="#0000ff" d="M12 12h12v12H12z"/></svg>';

    #[Test]
    public function reading_is_icons_view_and_writing_icons_manage(): void
    {
        $icon = $this->icon('deck');

        $this->getJson(self::API)->assertUnauthorized();

        $nobody = $this->admin(false, ['pages.view']);
        $this->actingAs($nobody, 'cms')->getJson(self::API)->assertForbidden();

        $reader = $this->admin(false, ['icons.view']);
        $this->actingAs($reader, 'cms')->getJson(self::API)->assertOk();
        $this->actingAs($reader, 'cms')->getJson(self::API.'/'.$icon->id)->assertOk();
        $this->actingAs($reader, 'cms')->postJson(self::API, ['values' => ['name' => 'pool', 'svg' => self::DECK]])->assertForbidden();
        $this->actingAs($reader, 'cms')->postJson(self::API.'/preview', ['values' => ['svg' => self::DECK]])->assertForbidden();
        $this->actingAs($reader, 'cms')->putJson(self::API.'/'.$icon->id, ['values' => ['name' => 'pool']])->assertForbidden();
        $this->actingAs($reader, 'cms')->deleteJson(self::API.'/'.$icon->id)->assertForbidden();

        $manager = $this->admin(false, ['icons.view', 'icons.manage']);
        $this->actingAs($manager, 'cms')->postJson(self::API, ['values' => ['name' => 'pool', 'svg' => self::DECK]])->assertCreated();
    }

    #[Test]
    public function the_list_is_the_theme_and_the_site_with_the_places_and_the_sprites(): void
    {
        $this->icon('deck');
        $this->publishThemeSprite();
        $this->places(['deck' => 2, 'phone' => 1]);

        $answer = $this->actingAs($this->admin(), 'cms')->getJson(self::API)->assertOk()->json();
        $byName = array_column($answer['data'], null, 'name');

        $this->assertSame('site', $byName['deck']['group']);
        $this->assertSame(2, $byName['deck']['usage_count']);
        $this->assertFalse($byName['deck']['shadowed']);
        $this->assertIsInt($byName['deck']['id']);
        $this->assertSame('theme', $byName['phone']['group']);
        $this->assertSame(1, $byName['phone']['usage_count']);
        $this->assertSame(0, $byName['mail']['usage_count']);
        $this->assertNotNull($answer['sprite']['theme']);
        $this->assertNotNull($answer['sprite']['site']);
        $this->assertSame(1, $answer['site_count']);
        $this->assertSame(500, $answer['most']);

        $site = $this->actingAs($this->admin(), 'cms')->getJson(self::API.'?group=site&search=dec')->assertOk()->json('data');
        $this->assertSame(['deck'], array_column($site, 'name'));
    }

    /* The list asks the table once; the counts of the places are kept in the cache. */
    #[Test]
    public function the_list_asks_the_table_once(): void
    {
        $this->icon('deck');
        $this->icon('pool');
        $admin = $this->admin();
        $this->actingAs($admin, 'cms')->getJson(self::API)->assertOk();

        $queries = array_map(strval(...), array_column($this->recordQueries(fn () => $this->actingAs($admin, 'cms')->getJson(self::API)->assertOk())->queries, 'query'));

        $this->assertCount(1, array_filter($queries, static fn (string $sql): bool => preg_match('/\bfrom\s+["`]?icons\b/i', $sql) === 1), implode("\n", $queries));
    }

    #[Test]
    public function an_icon_is_added_from_the_form_cleaned_and_drawn_from_the_new_sprite(): void
    {
        $admin = $this->admin();

        $made = $this->actingAs($admin, 'cms')->postJson(self::API, ['values' => [
            'name' => 'deck',
            'svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" onload="alert(1)"><script>alert(1)</script><path fill="#123456" d="M3 10h18v2H3z"/></svg>',
            'source' => 'material-symbols:deck',
            'license' => 'Apache-2.0',
            'keep_colors' => false,
        ]])->assertCreated()->json('data');

        $this->assertSame('deck', $made['values']['name']);
        $this->assertStringNotContainsString('script', $made['values']['svg']);
        $this->assertStringContainsString('currentColor', $made['values']['svg']);
        $this->assertEqualsCanonicalizing(['<script>', 'onload'], $made['dropped']);
        $this->assertSame(1, $made['recoloured']);
        $this->assertSame([], $made['places']);
        $this->assertSame(['id' => $admin->id, 'name' => $admin->name], $made['icon']['updated_by']);
        $this->assertNotNull($made['icon']['sprite']);
        $this->assertTrue($this->app->make(SiteIconManifest::class)->has('deck'));
    }

    #[Test]
    public function a_refusal_is_said_under_its_field(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin, 'cms')->postJson(self::API, ['values' => ['name' => 'phone', 'svg' => self::DECK]])
            ->assertUnprocessable()->assertJsonValidationErrors(['name' => 'icon of the theme']);
        $this->actingAs($admin, 'cms')->postJson(self::API, ['values' => ['name' => 'Deck Icon', 'svg' => self::DECK]])
            ->assertUnprocessable()->assertJsonValidationErrors(['name']);
        $this->actingAs($admin, 'cms')->postJson(self::API, ['values' => ['name' => 'deck', 'svg' => '<p>not an icon</p>']])
            ->assertUnprocessable()->assertJsonValidationErrors(['svg']);
        $this->actingAs($admin, 'cms')->postJson(self::API, ['values' => ['name' => 'logo', 'svg' => self::LOGO]])
            ->assertUnprocessable()->assertJsonValidationErrors(['svg' => 'keep_colors']);
        $this->actingAs($admin, 'cms')->postJson(self::API, ['values' => ['name' => 'logo', 'svg' => self::LOGO, 'keep_colors' => true]])
            ->assertCreated()->assertJsonPath('data.values.keep_colors', true);

        $this->assertSame(['logo'], SiteIcon::query()->pluck('name')->all());
    }

    #[Test]
    public function the_preview_is_the_servers_cleaning_and_writes_nothing(): void
    {
        $preview = $this->actingAs($this->admin(), 'cms')->postJson(self::API.'/preview', ['values' => [
            'name' => 'deck',
            'svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><a href="https://example.test"><path fill="#123456" d="M3 10h18v2H3z"/></a></svg>',
        ]])->assertOk()->json('data');

        $this->assertStringNotContainsString('example.test', $preview['svg']);
        $this->assertContains('<a>', $preview['dropped']);
        $this->assertSame('0 0 24 24', $preview['view_box']);
        $this->assertFalse($preview['multicolour']);
        $this->assertSame(0, SiteIcon::query()->count());
        $this->assertSame([], $this->app->make(SiteIconManifest::class)->names());

        $this->actingAs($this->admin(), 'cms')->postJson(self::API.'/preview', ['values' => ['svg' => self::LOGO]])
            ->assertUnprocessable()->assertJsonValidationErrors(['svg']);
    }

    #[Test]
    public function the_form_changes_what_changed_and_keeps_a_kept_colour(): void
    {
        $admin = $this->admin();
        $id = $this->actingAs($admin, 'cms')->postJson(self::API, ['values' => ['name' => 'logo', 'svg' => self::LOGO, 'keep_colors' => true]])->json('data.icon.id');
        $stored = SiteIcon::query()->findOrFail($id)->svg;

        // The form sends back what it was given: the markup is not cleaned again, so its colours stay.
        $saved = $this->actingAs($admin, 'cms')->putJson(self::API.'/'.$id, ['values' => [
            'name' => 'brand', 'svg' => $stored, 'keep_colors' => false, 'source' => 'upload', 'license' => '',
        ]])->assertOk()->json('data');

        $this->assertSame('brand', $saved['values']['name']);
        $this->assertSame('upload', $saved['values']['source']);
        $this->assertNull($saved['values']['license']);
        $this->assertTrue($saved['values']['keep_colors']);
        $this->assertTrue($this->app->make(SiteIconManifest::class)->has('brand'));
    }

    #[Test]
    public function a_used_icon_is_renamed_never_and_deleted_only_when_forced(): void
    {
        $icon = $this->icon('deck');
        $this->places(['deck' => 1]);
        $admin = $this->admin();

        $show = $this->actingAs($admin, 'cms')->getJson(self::API.'/'.$icon->id)->assertOk()->json('data');
        $this->assertSame('block', $show['places'][0]['kind']);

        $this->actingAs($admin, 'cms')->putJson(self::API.'/'.$icon->id, ['values' => ['name' => 'terrace']])
            ->assertUnprocessable()->assertJsonValidationErrors(['name' => 'in use']);

        $refused = $this->actingAs($admin, 'cms')->deleteJson(self::API.'/'.$icon->id)->assertStatus(409)->json();
        $this->assertCount(1, $refused['places']);
        $this->assertTrue(SiteIcon::query()->whereKey($icon->id)->exists());

        $this->actingAs($admin, 'cms')->deleteJson(self::API.'/'.$icon->id.'?force=1')->assertNoContent();
        $this->assertFalse(SiteIcon::query()->whereKey($icon->id)->exists());
        $this->assertFalse($this->app->make(SiteIconManifest::class)->has('deck'));
    }

    /* Decision 1: `source: "theme"` is whatever `<x-theme::icon>` prints — the site's icons too. */
    #[Test]
    public function the_picker_of_the_themes_icons_offers_the_sites_under_their_heading(): void
    {
        Screens::register('flats.form', [
            ['id' => 'mark', 'type' => 'wx-icon-picker', 'name' => 'mark', 'props' => ['source' => 'theme']],
        ]);
        $this->publishThemeSprite();

        // No icons of the site: the field as it always was.
        $before = collect(Screens::render('flats.form'))->keyBy('id')['mark']['props'];
        $this->assertArrayHasKey('icons', $before);
        $this->assertArrayNotHasKey('groups', $before);

        $this->icon('deck');
        // A row the theme took the name of is drawn from the theme, so the site's group leaves it out.
        $this->icon('phone');
        $this->app->forgetScopedInstances();

        $groups = collect(Screens::render('flats.form'))->keyBy('id')['mark']['props']['groups'];

        $this->assertSame(['Theme', 'Site'], array_column($groups, 'label'));
        $this->assertContains('phone', $groups[0]['icons']);
        $this->assertSame(['deck'], $groups[1]['icons']);
        $this->assertStringContainsString('/storage/webx-icons/', (string) $groups[1]['sprite']);
    }

    /**
     * Where the names stand, as a source of places would say: `count` places of a block each.
     *
     * @param  array<string, int>  $counts
     */
    private function places(array $counts): void
    {
        $source = new class($counts) implements IconUsageSource
        {
            /** @param array<string, int> $counts */
            public function __construct(private readonly array $counts) {}

            public function find(array $names): iterable
            {
                foreach ($names as $name) {
                    for ($index = 1; $index <= ($this->counts[$name] ?? 0); $index++) {
                        yield new IconPlace($name, 'block', 'Page', $index, "Page {$index}", null, 'icon', true, false);
                    }
                }
            }

            public function groups(): array
            {
                return [];
            }
        };

        $this->app->instance('test.icon-places', $source);
        $this->app->tag(['test.icon-places'], IconUsage::TAG);
    }
}
