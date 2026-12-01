<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests;

use Illuminate\Support\Facades\Artisan;
use PHPUnit\Framework\Attributes\Test;
use WebxUi\Admin\Doctor\Diagnosis;
use WebxUi\Icons\Doctor\SiteIconsCheck;
use WebxUi\Icons\Exceptions\IconRefused;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\SiteIconFiles;
use WebxUi\Icons\SiteIconWriter;

/**
 * A layer of the theme hands its icons over to the content (SITE_ICONS §12, stage I6): the files
 * become rows through the white list, shadowed while the layer still has them — and
 * `webx:theme:check` and the doctor say so (§7).
 */
final class ImportTest extends TestCase
{
    #[Test]
    public function a_layer_hands_its_icons_over_to_the_table(): void
    {
        $this->artisan('webx:icons:import', ['layer' => 'theme-default', 'names' => ['phone', 'mail']])
            ->expectsOutputToContain('Imported 2 icons from webx-ui/theme-default')
            ->assertSuccessful();

        $phone = SiteIcon::query()->where('name', 'phone')->firstOrFail();
        $this->assertSame('theme:webx-ui/theme-default', $phone->source);
        $this->assertSame('MIT', $phone->license);
        $this->assertStringContainsString('<svg', $phone->svg);
        $this->assertSame(['mail', 'phone'], SiteIcon::query()->orderBy('name')->pluck('name')->all());
        $this->assertSame(['mail' => 1, 'phone' => 1], $this->app->make(SiteIconFiles::class)->read()['icons'] ?? null, 'the sprite is built');
    }

    #[Test]
    public function the_whole_layer_comes_over_and_a_second_run_leaves_the_rows_be(): void
    {
        $files = glob(dirname(__DIR__, 2).'/theme-default/icons/*.svg') ?: [];

        $this->artisan('webx:icons:import', ['layer' => 'webx-ui/theme-default'])->assertSuccessful();
        $this->assertSame(count($files), SiteIcon::query()->count());

        $phone = SiteIcon::query()->where('name', 'phone')->firstOrFail();
        $phone->update(['source' => 'kept']);

        $this->artisan('webx:icons:import', ['layer' => 'theme-default', 'names' => ['phone']])
            ->expectsOutputToContain('already an icon of the site')
            ->assertSuccessful();
        $this->assertSame('kept', $phone->fresh()?->source);
    }

    #[Test]
    public function a_dry_run_writes_nothing(): void
    {
        $this->artisan('webx:icons:import', ['layer' => 'theme-default', 'names' => ['phone'], '--dry-run' => true])
            ->expectsOutputToContain('Dry run, nothing written')
            ->assertSuccessful();

        $this->assertSame(0, SiteIcon::query()->count());
        $this->assertNull($this->app->make(SiteIconFiles::class)->read());
    }

    #[Test]
    public function an_unknown_layer_or_icon_is_refused(): void
    {
        $this->artisan('webx:icons:import', ['layer' => 'theme-nowhere'])
            ->expectsOutputToContain('No layer [theme-nowhere] in the theme chain: webx-ui/theme-default')
            ->assertFailed();

        $this->artisan('webx:icons:import', ['layer' => 'theme-default', 'names' => ['phone', 'sofa']])
            ->expectsOutputToContain('has no icons/sofa.svg')
            ->assertFailed();

        $this->assertSame(0, SiteIcon::query()->count(), 'nothing of a refused list is written');
    }

    #[Test]
    public function the_writer_still_keeps_the_theme_names_off_a_create(): void
    {
        $this->artisan('webx:icons:import', ['layer' => 'theme-default', 'names' => ['phone']])->assertSuccessful();

        $this->expectException(IconRefused::class);
        $this->expectExceptionMessage('phone is an icon of the theme');
        $this->app->make(SiteIconWriter::class)->create('phone', '<svg viewBox="0 0 24 24"><path d="M2 2h20v20H2z"/></svg>', null, null);
    }

    #[Test]
    public function theme_check_notes_a_shadowed_icon_and_counts_no_finding(): void
    {
        // The chain of the tests misses the widgets theme-default's compositions name: what the
        // check finds besides the icons is the same before and after.
        $this->icon('sofa');
        $code = Artisan::call('webx:theme:check');
        $before = Artisan::output();
        $this->assertStringNotContainsString('shadowed', $before);

        $this->artisan('webx:icons:import', ['layer' => 'theme-default', 'names' => ['phone']])->assertSuccessful();

        $this->assertSame($code, Artisan::call('webx:theme:check'), 'a note, not a refusal');
        $output = Artisan::output();
        $this->assertStringContainsString('theme-default/icons/phone.svg', $output);
        $this->assertStringContainsString("note: the site's icon phone is shadowed", $output);
        $this->assertStringNotContainsString('icon sofa', $output);
        $this->assertSame(self::findings($before), self::findings($output));
    }

    #[Test]
    public function the_doctor_warns_about_a_shadowed_icon(): void
    {
        $this->icon('sofa');
        $this->assertSame([Diagnosis::OK], $this->states());

        $this->artisan('webx:icons:import', ['layer' => 'theme-default', 'names' => ['phone']])->assertSuccessful();

        $diagnoses = $this->app->make(SiteIconsCheck::class)->run();
        $this->assertSame([Diagnosis::WARN], array_map(static fn (Diagnosis $found): string => $found->state, $diagnoses));
        $this->assertStringStartsWith('phone: the theme has an icon by that name', $diagnoses[0]->detail);
    }

    /** What the check counts against the chain: its last line, «N findings» or the green summary. */
    private static function findings(string $output): string
    {
        preg_match('/\d+ findings? in the chain|knows only tokens/', $output, $found);

        return $found[0] ?? '';
    }

    /** @return list<string> */
    private function states(): array
    {
        return array_map(static fn (Diagnosis $found): string => $found->state, $this->app->make(SiteIconsCheck::class)->run());
    }
}
