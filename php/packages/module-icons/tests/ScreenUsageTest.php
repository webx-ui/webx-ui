<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use WebxUi\Admin\Facades\Screens;
use WebxUi\Admin\History\HistoryTypes;
use WebxUi\Admin\Screens\ScreenRegistry;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\Tests\Fixtures\Card;
use WebxUi\Icons\Usage\IconUsage;
use WebxUi\Settings\Models\Setting;
use WebxUi\Settings\Settings;
use WebxUi\Settings\SettingsServiceProvider;

/**
 * Where an icon stands on the screens of the panel (SITE_ICONS §8.2, source 3, stage I5): a picker
 * a project puts on the settings or on a module's form. Such an icon is found, counted, and is
 * neither renamed nor deleted without saying where.
 */
final class ScreenUsageTest extends AgentTestCase
{
    /**
     * @param  Application  $app
     * @return list<class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [...parent::getPackageProviders($app), SettingsServiceProvider::class];
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        // Registered the way a module does it, from its provider: before the panel boots.
        $app->resolving(HistoryTypes::class, static function (HistoryTypes $types): void {
            $types->register('cards.card', Card::class, permission: 'icons.view');
        });
    }

    protected function defineDatabaseMigrations(): void
    {
        parent::defineDatabaseMigrations();

        Schema::create('cards', function (Blueprint $table): void {
            $table->id();
            $table->string('title')->nullable();
            $table->json('extra')->nullable();
            $table->draft();
            $table->timestamps();
        });
    }

    protected function setUp(): void
    {
        parent::setUp();

        Screens::extend('settings.index', [[
            'op' => 'add',
            'target' => 'general-card',
            'node' => ['id' => 'brand-icon', 'type' => 'wx-icon-picker', 'name' => 'brand.icon', 'label' => 'Brand icon', 'props' => ['source' => 'theme']],
        ], [
            'op' => 'add',
            'target' => 'general-card',
            'node' => ['id' => 'motto', 'type' => 'wx-input', 'name' => 'brand.motto', 'label' => 'Motto'],
        ]]);

        $this->app->make(ScreenRegistry::class)->register(Card::SCREEN, [
            ['id' => 'title', 'type' => 'wx-input', 'name' => 'title'],
            ['id' => 'badge', 'type' => 'wx-icon-picker', 'name' => 'badge', 'props' => ['source' => 'theme']],
            ['id' => 'perks', 'type' => 'wx-repeater', 'name' => 'perks', 'children' => [
                ['id' => 'perk-icon', 'type' => 'wx-icon-picker', 'name' => 'icon', 'props' => ['source' => 'theme']],
                ['id' => 'perk-label', 'type' => 'wx-input', 'name' => 'label'],
            ]],
        ]);
    }

    #[Test]
    public function an_icon_in_a_setting_is_found_and_not_deleted(): void
    {
        $this->icon('deck');
        $this->icon('lamp');
        Setting::query()->create(['key' => 'brand.icon', 'value' => 'deck']);
        // A word in a text field is not an icon.
        Setting::query()->create(['key' => 'brand.motto', 'value' => 'lamp']);

        $usage = $this->app->make(IconUsage::class)->of(['deck', 'lamp']);

        $this->assertSame([[
            'kind' => 'setting', 'model' => Setting::class, 'id' => 'brand.icon', 'title' => 'Brand icon', 'url' => null,
            'field' => 'brand.icon', 'live' => true, 'draft' => false,
        ]], $usage['deck']);
        $this->assertSame([], $usage['lamp']);

        $this->agent('icons_delete', ['name' => 'deck'])->assertHasErrors(['deck is in use in 1 place(s)', 'force']);
        $this->agent('icons_update', ['name' => 'deck', 'new_name' => 'table'])->assertHasErrors(['deck']);
        $this->assertTrue(SiteIcon::query()->where('name', 'deck')->exists());

        $forced = $this->content($this->agent('icons_delete', ['name' => 'deck', 'force' => true]));
        $this->assertTrue($forced['deleted']);
        $this->assertSame('setting', $forced['places'][0]['kind']);
    }

    #[Test]
    public function an_icon_in_a_record_is_found_live_and_in_the_draft(): void
    {
        $card = Card::query()->create([
            'title' => 'Plan',
            'extra' => ['badge' => 'deck', 'perks' => [['icon' => 'table', 'label' => 'lamp'], ['icon' => '', 'label' => 'x']]],
            'draft' => ['extra' => ['badge' => 'lamp', 'perks' => [['icon' => 'table', 'label' => 'y']]]],
        ]);
        // A record without a draft: its draft is the record itself.
        Card::query()->create(['title' => 'Basic', 'extra' => ['badge' => 'deck']]);

        $usage = $this->app->make(IconUsage::class)->of(['deck', 'table', 'lamp', 'sofa']);

        $this->assertSame([
            ['screen', $card->id, 'Plan', 'cards.form.badge', true, false],
            ['screen', $card->id + 1, 'Basic', 'cards.form.badge', true, true],
        ], array_map(static fn (array $place): array => [$place['kind'], $place['id'], $place['title'], $place['field'], $place['live'], $place['draft']], $usage['deck']));
        $this->assertSame([['cards.form.perks.icon', true, true]], array_map(static fn (array $place): array => [$place['field'], $place['live'], $place['draft']], $usage['table']));
        // Only the draft picks lamp; the repeater's label is a word, not an icon.
        $this->assertSame([['cards.form.badge', false, true]], array_map(static fn (array $place): array => [$place['field'], $place['live'], $place['draft']], $usage['lamp']));
        $this->assertSame([], $usage['sofa']);
    }

    #[Test]
    public function the_counts_follow_the_records_and_the_settings(): void
    {
        $this->app['config']->set('webx-cache.enabled', true);

        $usage = $this->app->make(IconUsage::class);
        $this->assertSame(['deck' => 0, 'lamp' => 0], $usage->counts(['deck', 'lamp']));

        $card = Card::query()->create(['title' => 'Plan', 'extra' => ['badge' => 'deck']]);
        $this->assertSame(['deck' => 1, 'lamp' => 0], $usage->counts(['deck', 'lamp']));

        $card->update(['extra' => ['badge' => 'lamp']]);
        $this->assertSame(['deck' => 0, 'lamp' => 1], $usage->counts(['deck', 'lamp']));

        $this->app->make(Settings::class)->save(['brand.icon' => 'deck']);
        $this->assertSame(['deck' => 1, 'lamp' => 1], $usage->counts(['deck', 'lamp']));
    }

    #[Test]
    public function a_screen_without_a_picker_is_not_read(): void
    {
        Screens::extend(Card::SCREEN, [['op' => 'remove', 'target' => 'badge'], ['op' => 'remove', 'target' => 'perks']]);
        Card::query()->create(['title' => 'Plan', 'extra' => ['badge' => 'deck']]);

        $this->assertSame([], $this->app->make(IconUsage::class)->of(['deck'])['deck']);
    }
}
