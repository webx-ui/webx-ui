<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests;

use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use WebxUi\Cache\CacheGroups;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\SiteIconFiles;
use WebxUi\Icons\SiteIconsBuilder;

/**
 * The table as the files a page reads (SITE_ICONS §5.1, §5.3): a sprite named by its content, a
 * manifest written whole or not at all, the earlier three sprites kept for the pages cached with
 * them, and nothing written when nothing changed.
 */
final class BuilderTest extends TestCase
{
    #[Test]
    public function a_saved_icon_is_in_the_sprite_named_by_its_content(): void
    {
        $this->icon('deck');

        $manifest = $this->files()->read();
        $this->assertNotNull($manifest);
        $this->assertSame(['deck' => 1], $manifest['icons']);
        $this->assertMatchesRegularExpression('/^[0-9a-f]{12}$/', (string) $manifest['hash']);
        $this->assertSame('/storage/webx-icons/'.$manifest['hash'].'.svg', $manifest['url']);

        $sprite = (string) file_get_contents($this->files()->sprite((string) $manifest['hash']));
        $this->assertSame($manifest['hash'], substr(sha1($sprite), 0, 12));
        $this->assertStringStartsWith('<svg xmlns="http://www.w3.org/2000/svg">', $sprite);
        $this->assertStringContainsString('<symbol id="deck" viewBox="0 0 24 24"><path d="M2 2h20v20H2z"/></symbol>', $sprite);
    }

    #[Test]
    public function the_symbols_follow_the_names_whatever_order_they_were_saved_in(): void
    {
        $this->icon('sofa');
        $this->icon('deck');
        $this->icon('lamp');

        $manifest = $this->files()->read();
        $this->assertNotNull($manifest);
        $this->assertSame(['deck', 'lamp', 'sofa'], array_keys($manifest['icons']));

        $sprite = (string) file_get_contents($this->files()->sprite((string) $manifest['hash']));
        $this->assertLessThan(strpos($sprite, 'id="lamp"'), strpos($sprite, 'id="deck"'));
        $this->assertLessThan(strpos($sprite, 'id="sofa"'), strpos($sprite, 'id="lamp"'));
    }

    #[Test]
    public function a_site_without_icons_has_a_manifest_and_no_sprite(): void
    {
        $build = $this->builder()->build();

        $this->assertTrue($build->written);
        $this->assertNull($build->hash);

        $manifest = $this->files()->read();
        $this->assertNotNull($manifest);
        $this->assertSame([], $manifest['icons']);
        $this->assertNull($manifest['url']);
        $this->assertSame([], glob($this->files()->directory().'/*.svg') ?: []);
    }

    #[Test]
    public function nothing_changed_writes_nothing(): void
    {
        $this->icon('deck');
        $manifest = $this->files()->manifest();
        $before = (string) file_get_contents($manifest);

        // A manifest written again would carry a new time.
        $this->travel(5)->minutes();

        $build = $this->builder()->build();
        $this->assertFalse($build->written);
        $this->assertSame(1, $build->icons);
        $this->assertSame($before, file_get_contents($manifest));

        $this->assertTrue($this->builder()->build(force: true)->written, '--force writes it anyway');
    }

    #[Test]
    public function the_files_are_written_whole_and_nothing_is_left_beside_them(): void
    {
        $this->icon('deck');
        $this->icon('sofa');

        $manifest = $this->files()->manifest();
        $this->assertSame([], glob(dirname($manifest).'/.*.tmp') ?: [], 'the temporary file is renamed over the manifest');
        $this->assertSame([], glob($this->files()->directory().'/.*.tmp') ?: [], 'the temporary file is renamed over the sprite');

        $read = (static fn (): mixed => include $manifest)();
        $this->assertIsArray($read);
        $this->assertSame(SiteIconFiles::VERSION, $read['version']);
    }

    #[Test]
    public function the_current_sprite_and_three_earlier_ones_stay(): void
    {
        $hashes = [];

        foreach (['a', 'b', 'c', 'd', 'e'] as $name) {
            $this->icon($name);
            $hashes[] = (string) $this->files()->read()['hash'];
        }

        $manifest = $this->files()->read();
        $this->assertNotNull($manifest);
        $this->assertSame([$hashes[3], $hashes[2], $hashes[1]], $manifest['previous'], 'newest first');

        $kept = array_map(static fn (string $file): string => basename($file, '.svg'), glob($this->files()->directory().'/*.svg') ?: []);
        sort($kept);
        $expected = [$hashes[4], $hashes[3], $hashes[2], $hashes[1]];
        sort($expected);
        $this->assertSame($expected, $kept);
        $this->assertFileDoesNotExist($this->files()->sprite($hashes[0]));
    }

    #[Test]
    public function a_lost_manifest_removes_no_sprite_a_cached_page_may_link_to(): void
    {
        $this->icon('deck');
        $old = (string) $this->files()->read()['hash'];

        unlink($this->files()->manifest());
        $this->icon('sofa');

        $this->assertFileExists($this->files()->sprite($old));
    }

    #[Test]
    public function a_deleted_icon_leaves_the_sprite(): void
    {
        $this->icon('deck');
        $this->icon('sofa')->delete();

        $manifest = $this->files()->read();
        $this->assertNotNull($manifest);
        $this->assertSame(['deck' => 1], $manifest['icons']);
        $this->assertStringNotContainsString('id="sofa"', (string) file_get_contents($this->files()->sprite((string) $manifest['hash'])));
    }

    /** A row that reached the table past the white list — a dump, a snapshot of another site. */
    #[Test]
    public function a_row_written_past_the_white_list_is_cleaned_or_left_out(): void
    {
        $this->icon('deck');
        $this->icon('sofa');

        DB::table('icons')->where('name', 'deck')->update([
            'svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" onload="alert(1)"><script>alert(2)</script><path d="M1 1h2"/></svg>',
            'hash' => 'changed',
        ]);
        DB::table('icons')->where('name', 'sofa')->update(['svg' => '<html><body>not an icon</body></html>', 'hash' => 'changed']);

        $build = $this->builder()->build();

        $this->assertSame(['sofa'], array_keys($build->skipped));
        $sprite = (string) file_get_contents($this->files()->sprite((string) $build->hash));
        $this->assertStringContainsString('<symbol id="deck" viewBox="0 0 24 24"><path d="M1 1h2"/></symbol>', $sprite);
        $this->assertStringNotContainsString('alert', $sprite);
        $this->assertStringNotContainsString('id="sofa"', $sprite);
        $this->assertSame(['deck' => 1], $this->files()->read()['icons'] ?? null);
    }

    /** §5.4: the sprite's address is in cached HTML, so a new sprite moves the theme's group and its own. */
    #[Test]
    public function a_new_sprite_moves_the_groups_of_the_cached_html(): void
    {
        $groups = $this->app->make(CacheGroups::class);
        $theme = $groups->version(CacheGroups::THEME);
        $icons = $groups->version(SiteIconsBuilder::GROUP);

        $this->icon('deck');

        $this->assertGreaterThan($theme, $groups->version(CacheGroups::THEME));
        $this->assertGreaterThan($icons, $groups->version(SiteIconsBuilder::GROUP));

        $after = $groups->version(CacheGroups::THEME);
        $this->builder()->build();
        $this->assertSame($after, $groups->version(CacheGroups::THEME), 'nothing changed, nothing moved');
    }

    #[Test]
    public function the_hash_follows_the_markup(): void
    {
        $icon = $this->icon('deck');

        $this->assertSame(sha1($icon->svg), $icon->hash);
        $this->assertSame(sha1($icon->svg), SiteIcon::query()->value('hash'));
    }

    #[Test]
    public function the_command_builds_and_then_says_it_is_up_to_date(): void
    {
        $this->artisan('webx:icons:build')->expectsOutputToContain('Built: no icons, no sprite.')->assertSuccessful();
        $this->artisan('webx:icons:build')->expectsOutputToContain('Up to date: no icons, no sprite.')->assertSuccessful();

        $this->icon('deck');
        unlink($this->files()->manifest());

        $this->artisan('webx:icons:build')->expectsOutputToContain('Built: 1 icon in /storage/webx-icons/')->assertSuccessful();
    }

    private function builder(): SiteIconsBuilder
    {
        return $this->app->make(SiteIconsBuilder::class);
    }

    private function files(): SiteIconFiles
    {
        return $this->app->make(SiteIconFiles::class);
    }
}
