<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\Test;
use WebxUi\Admin\Testing\CountsQueries;
use WebxUi\Icons\SiteIconFiles;
use WebxUi\Icons\SiteIconManifest;
use WebxUi\Themes\Contracts\ExtraIcons;

/**
 * `<x-theme::icon>` with the site's icons beside the theme's (SITE_ICONS §5.2, §11): the theme
 * first, then the site, then an empty `<svg>` — and not one query for any of it, unless the
 * manifest was lost and this is the request that builds it again.
 */
final class RenderTest extends TestCase
{
    use CountsQueries;

    private const string EMPTY = '<svg class="theme-icon" width="1em" height="1em" fill="currentColor" aria-hidden="true" focusable="false"></svg>';

    #[Test]
    public function a_site_icon_is_drawn_from_the_site_sprite_with_no_query(): void
    {
        $this->icon('deck');
        $this->publishThemeSprite();
        $hash = (string) $this->app->make(SiteIconFiles::class)->read()['hash'];
        $this->newRequest();

        $html = $this->assertQueriesWithin(0, static fn (): string => Blade::render('<x-theme::icon name="deck" /><x-theme::icon name="phone" /><x-theme::icon name="fax" />'));

        $this->assertStringContainsString('/storage/webx-icons/'.$hash.'.svg#deck"/>', $html);
        $this->assertStringContainsString('/themes/icons/', $html);
        $this->assertStringContainsString('icons.svg#phone"/>', $html, 'the theme\'s own icon is still the theme\'s');
        $this->assertStringContainsString(self::EMPTY, $html, 'an unknown name is an empty svg');
    }

    /** §7: a name the theme took later stays the theme's — its templates never change their look. */
    #[Test]
    public function the_theme_wins_a_name_both_have(): void
    {
        $this->icon('phone');
        $this->publishThemeSprite();
        $this->newRequest();

        $html = Blade::render('<x-theme::icon name="phone" />');

        $this->assertStringContainsString('/themes/icons/', $html);
        $this->assertStringNotContainsString('webx-icons', $html);
    }

    #[Test]
    public function debug_says_where_a_name_was_looked_for(): void
    {
        config()->set('app.debug', true);
        $this->newRequest();

        $this->assertStringContainsString('no icon fax in the theme nor among the icons of the site', Blade::render('<x-theme::icon name="fax" />'));
    }

    #[Test]
    public function the_names_of_the_site_are_the_manifest(): void
    {
        $this->icon('sofa');
        $this->icon('deck');
        $this->newRequest();

        $this->assertSame(['deck', 'sofa'], $this->app->make(ExtraIcons::class)->names());
        $this->assertInstanceOf(SiteIconManifest::class, $this->app->make(ExtraIcons::class));
    }

    /** §11, the third insurance: a manifest lost while the table was not is built by the first request. */
    #[Test]
    public function a_lost_manifest_is_built_again_by_the_request_that_finds_it(): void
    {
        $this->icon('deck');
        $files = $this->app->make(SiteIconFiles::class);
        unlink($files->manifest());
        $this->newRequest();

        $html = $this->assertQueriesWithin(1, static fn (): string => Blade::render('<x-theme::icon name="deck" />'), 'the request that heals reads the table once');

        $this->assertStringContainsString('#deck"/>', $html);
        $this->assertFileExists($files->manifest());

        $this->newRequest();
        $this->assertQueriesWithin(0, static fn (): string => Blade::render('<x-theme::icon name="deck" />'), 'and the next one reads nothing again');
    }

    /** Another request is building it: this one draws an empty icon rather than wait. */
    #[Test]
    public function a_request_does_not_wait_for_another_one_building(): void
    {
        $this->icon('deck');
        $files = $this->app->make(SiteIconFiles::class);
        unlink($files->manifest());

        $lock = Cache::lock(SiteIconManifest::LOCK, 10);
        $this->assertTrue($lock->get());
        $this->newRequest();

        $html = $this->assertQueriesWithin(0, static fn (): string => Blade::render('<x-theme::icon name="deck" />'));

        $this->assertStringContainsString(self::EMPTY, $html);
        $this->assertFileDoesNotExist($files->manifest());

        $lock->release();
    }

    /** What a page of a fresh request sees: the scoped instances of the last one forgotten. */
    private function newRequest(): void
    {
        $this->app->forgetScopedInstances();
    }
}
