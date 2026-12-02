<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests;

use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use WebxUi\Admin\Doctor\Diagnosis;
use WebxUi\Admin\Snapshots\SnapshotTables;
use WebxUi\Admin\Snapshots\TableGroup;
use WebxUi\Icons\Doctor\SiteIconsCheck;
use WebxUi\Icons\SiteIconFiles;
use WebxUi\Themes\SvgSymbol;

/**
 * Stage and dev after a snapshot (SITE_ICONS §11): the rows travel, the files do not — so a
 * restore builds them, and the doctor says when the files are behind the rows anyway.
 */
final class RestoreTest extends TestCase
{
    #[Test]
    public function the_icons_travel_as_content_and_a_restore_builds_the_sprite(): void
    {
        $tables = $this->app->make(SnapshotTables::class);

        $this->assertSame(TableGroup::Content, $tables->groupOf('icons'));
        $this->assertContains(['command' => 'webx:icons:build', 'parameters' => []], $tables->afterRestoreCommands());
    }

    /** What a restore does to a site: the rows replaced under the files, then its command. */
    #[Test]
    public function rows_poured_under_the_files_are_drawn_after_the_command_of_the_restore(): void
    {
        $this->icon('deck');
        $files = $this->app->make(SiteIconFiles::class);

        $this->pour('sofa');
        $this->assertSame(['deck' => 1], $files->read()['icons'] ?? null, 'the rows changed under the files');

        $this->artisan('webx:icons:build')->assertSuccessful();

        $this->assertSame(['sofa' => 1], $files->read()['icons'] ?? null);
    }

    #[Test]
    public function the_doctor_says_when_the_files_are_behind_the_rows(): void
    {
        $this->icon('deck');
        $this->assertSame([Diagnosis::OK], $this->states());

        $this->pour('sofa');
        $diagnoses = $this->app->make(SiteIconsCheck::class)->run();
        $this->assertSame([Diagnosis::WARN], array_map(static fn (Diagnosis $found): string => $found->state, $diagnoses));
        $this->assertStringContainsString('php artisan webx:icons:build', $diagnoses[0]->detail);

        $this->artisan('webx:icons:build')->assertSuccessful();
        $this->assertSame([Diagnosis::OK], $this->states());

        unlink($this->app->make(SiteIconFiles::class)->manifest());
        $this->assertSame([Diagnosis::WARN], $this->states(), 'a lost manifest too');
    }

    #[Test]
    public function the_doctor_says_when_the_sprite_is_gone_from_the_disk(): void
    {
        $this->icon('deck');
        $files = $this->app->make(SiteIconFiles::class);
        unlink($files->sprite((string) $files->read()['hash']));

        $diagnoses = $this->app->make(SiteIconsCheck::class)->run();
        $this->assertSame(Diagnosis::WARN, $diagnoses[0]->state);
        $this->assertStringContainsString('is not on the disk', $diagnoses[0]->detail);
    }

    #[Test]
    public function the_doctor_says_when_a_site_keeps_more_icons_than_its_limit(): void
    {
        config()->set('webx-icons.limits.icons', 1);
        $this->icon('deck');
        $this->icon('sofa');

        $diagnoses = $this->app->make(SiteIconsCheck::class)->run();
        $this->assertTrue($diagnoses[0]->content);
        $this->assertStringContainsString('2 icons, more than the 1', $diagnoses[0]->detail);
    }

    /** The table replaced by a restore: no model, no event, no build. */
    private function pour(string $name): void
    {
        $svg = SvgSymbol::sanitize('<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/></svg>', $name)->document();

        DB::table('icons')->delete();
        DB::table('icons')->insert(['name' => $name, 'svg' => $svg, 'view_box' => '0 0 24 24', 'hash' => sha1($svg), 'created_at' => now(), 'updated_at' => now()]);
    }

    /** @return list<string> */
    private function states(): array
    {
        return array_map(static fn (Diagnosis $found): string => $found->state, $this->app->make(SiteIconsCheck::class)->run());
    }
}
