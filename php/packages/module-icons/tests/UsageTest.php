<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use WebxUi\Blocks\BlocksServiceProvider;
use WebxUi\Blocks\BlockTypes;
use WebxUi\Blocks\Models\Block;
use WebxUi\Blocks\Models\Region;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\Tests\Fixtures\Page;
use WebxUi\Icons\Usage\IconUsage;

/**
 * Where an icon stands (SITE_ICONS §8.2) on a site with blocks: the fields of the content — live
 * and draft, inside a repeater, in a region — and the templates of the types. A used icon is
 * neither renamed nor deleted without saying where; `force` deletes it anyway.
 */
final class UsageTest extends AgentTestCase
{
    /**
     * @param  Application  $app
     * @return list<class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [...parent::getPackageProviders($app), BlocksServiceProvider::class];
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('webx-blocks.entities', [Page::class]);
        $app['config']->set('webx-blocks.regions', ['footer' => ['title' => 'Footer']]);
    }

    protected function defineDatabaseMigrations(): void
    {
        parent::defineDatabaseMigrations();

        Schema::create('pages', function (Blueprint $table): void {
            $table->id();
            $table->string('title')->nullable();
            $table->blocks();
            $table->draft();
            $table->timestamps();
        });
    }

    protected function setUp(): void
    {
        parent::setUp();

        $features = Block::query()->create(['slug' => 'features', 'title' => 'Features']);
        $features->saveVersion([
            'template' => '<ul>@foreach ($items ?? [] as $item)<li><x-theme::icon :name="$item[\'icon\'] ?? \'\'" /></li>@endforeach</ul>',
            'schema' => [
                ['id' => 'heading', 'type' => 'wx-input'],
                ['id' => 'mark', 'type' => 'wx-icon-picker', 'props' => ['source' => 'theme']],
                ['id' => 'items', 'type' => 'wx-repeater', 'children' => [
                    ['id' => 'icon', 'type' => 'wx-icon-picker', 'props' => ['source' => 'theme']],
                    ['id' => 'label', 'type' => 'wx-input'],
                ]],
            ],
        ]);
        $features->publish();

        $badge = Block::query()->create(['slug' => 'badge', 'title' => 'Badge']);
        $badge->saveVersion(['template' => '<span><x-theme::icon name="sofa" class="x" /> <x-theme::icon :name="$icon ?? \'\'" /></span>', 'schema' => []]);
        $badge->publish();
        $badge->saveVersion(['template' => '<span><x-theme::icon class="x" name=\'chair\' /></span>', 'schema' => []]);

        $this->app->make(BlockTypes::class)->forget();
    }

    #[Test]
    public function the_places_are_the_fields_by_schema_and_the_templates_by_tag(): void
    {
        $page = Page::query()->create([
            'title' => 'Home',
            'blocks' => [
                $this->features('deck', ['table', 'deck']),
                // A word in a text field is not an icon.
                ['key' => 'h', 'type' => 'features', 'values' => ['heading' => 'sofa']],
            ],
            'draft' => ['blocks' => [$this->features(null, ['table', 'lamp'])]],
        ]);

        (new Region)->forceFill(['name' => 'footer', 'blocks' => [$this->features('lamp', [])]])->save();

        $usage = $this->app->make(IconUsage::class)->of(['deck', 'table', 'lamp', 'sofa', 'chair', 'nothing']);

        $this->assertSame([[
            'kind' => 'block', 'model' => Page::class, 'id' => $page->id, 'title' => 'Home', 'url' => null,
            'field' => 'features.mark', 'live' => true, 'draft' => false,
        ], [
            'kind' => 'block', 'model' => Page::class, 'id' => $page->id, 'title' => 'Home', 'url' => null,
            'field' => 'features.icon', 'live' => true, 'draft' => false,
        ]], $usage['deck']);

        $this->assertSame([[true, true]], array_map(static fn (array $place): array => [$place['live'], $place['draft']], $usage['table']));

        $lamp = array_column($usage['lamp'], null, 'kind');
        $this->assertSame([false, true], [$lamp['block']['live'], $lamp['block']['draft']]);
        $this->assertSame(['footer', 'features.mark'], [$lamp['region']['id'], $lamp['region']['field']]);

        // The published template names sofa; the draft names chair. `:name` is a field.
        $this->assertSame([['template', 'badge', true, false]], array_map(static fn (array $place): array => [$place['kind'], $place['id'], $place['live'], $place['draft']], $usage['sofa']));
        $this->assertSame([['template', 'badge', false, true]], array_map(static fn (array $place): array => [$place['kind'], $place['id'], $place['live'], $place['draft']], $usage['chair']));

        $this->assertSame([], $usage['nothing']);
    }

    #[Test]
    public function the_counts_follow_the_content(): void
    {
        $this->app['config']->set('webx-cache.enabled', true);

        $page = Page::query()->create(['title' => 'Home', 'blocks' => [$this->features('deck', [])]]);
        $usage = $this->app->make(IconUsage::class);

        $this->assertSame(['deck' => 1, 'lamp' => 0], $usage->counts(['lamp', 'deck']));

        $page->update(['blocks' => [$this->features('deck', ['lamp'])]]);

        $this->assertSame(['deck' => 1, 'lamp' => 1], $usage->counts(['lamp', 'deck']));
    }

    #[Test]
    public function a_used_icon_is_neither_renamed_nor_deleted_without_force(): void
    {
        $this->agent('icons_create', ['name' => 'deck', 'svg' => self::DECK])->assertOk();
        Page::query()->create(['title' => 'Home', 'blocks' => [$this->features('deck', [])]]);

        $this->agent('icons_update', ['name' => 'deck', 'new_name' => 'table'])
            ->assertHasErrors(['deck is in use in 1 place(s), which write the name', 'block Home (Page', 'features.mark, live']);
        $this->agent('icons_delete', ['name' => 'deck'])->assertHasErrors(['deck is in use in 1 place(s)', 'force']);

        // New markup under the same name is no rename.
        $this->agent('icons_update', ['name' => 'deck', 'svg' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/></svg>'])->assertOk();

        $listed = $this->content($this->agent('icons_list', ['group' => 'site', 'with_usage' => true]));
        $this->assertSame(1, $listed['icons'][0]['usage_count']);

        $usage = $this->content($this->agent('icons_usage', ['names' => ['deck', 'table']]));
        $this->assertCount(1, $usage['usage']['deck']);
        $this->assertSame([], $usage['usage']['table']);

        $would = $this->content($this->agent('icons_delete', ['name' => 'deck', 'force' => true, 'dry_run' => true]));
        $this->assertCount(1, $would['places']);
        $this->assertSame(1, SiteIcon::query()->count());

        $forced = $this->content($this->agent('icons_delete', ['name' => 'deck', 'force' => true]));
        $this->assertTrue($forced['deleted']);
        $this->assertSame('features.mark', $forced['places'][0]['field']);
        $this->assertSame(0, SiteIcon::query()->count());
    }

    /**
     * @param  list<string>  $items
     * @return array{key: string, type: string, values: array<string, mixed>}
     */
    private function features(?string $mark, array $items): array
    {
        return ['key' => 'k'.uniqid(), 'type' => 'features', 'values' => [
            'heading' => 'Why us',
            'mark' => $mark,
            'items' => array_map(static fn (string $icon): array => ['icon' => $icon, 'label' => 'deck'], $items),
        ]];
    }
}
