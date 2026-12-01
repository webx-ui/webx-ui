<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;
use Orchestra\Testbench\TestCase as Orchestra;
use WebxUi\Admin\AdminServiceProvider;
use WebxUi\Admin\Testing\MigratesOnce;
use WebxUi\Auth\AuthServiceProvider;
use WebxUi\Icons\IconsServiceProvider;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Localization\LocalizationServiceProvider;
use WebxUi\Mcp\McpServiceProvider;
use WebxUi\NestedSet\NestedSetServiceProvider;
use WebxUi\Routing\RoutingServiceProvider;
use WebxUi\Themes\SvgSymbol;
use WebxUi\Themes\ThemeIcons;
use WebxUi\Themes\ThemeLocator;
use WebxUi\Themes\ThemeServiceProvider;

abstract class TestCase extends Orchestra
{
    use MigratesOnce;

    /** A folder of its own for the public disk, the manifest and the theme's sprite. */
    protected string $root;

    /**
     * The module the way a site has it: the panel around it, and theme-default for the icons of
     * the theme that come first.
     *
     * @param  Application  $app
     * @return list<class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            LocalizationServiceProvider::class,
            NestedSetServiceProvider::class,
            RoutingServiceProvider::class,
            AdminServiceProvider::class,
            AuthServiceProvider::class,
            McpServiceProvider::class,
            ThemeServiceProvider::class,
            IconsServiceProvider::class,
        ];
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $this->root = str_replace('\\', '/', sys_get_temp_dir()).'/webx-icons-'.bin2hex(random_bytes(6));
        mkdir($this->root.'/public', 0755, true);
        $app->usePublicPath($this->root.'/public');

        $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
        $app['config']->set('app.url', 'https://example.test');
        $app['config']->set('app.debug', false);
        $app['config']->set('cache.default', 'array');
        $app['config']->set('webx-localization.locales', [['code' => 'en', 'default' => true]]);
        $app['config']->set('webx-localization.cache.enabled', false);
        $app['config']->set('webx-themes.theme', 'webx-ui/theme-default');
        $app['config']->set('webx-icons.sprite.root', $this->root.'/storage');
        $app['config']->set('webx-icons.manifest', $this->root.'/cache/webx-icons.php');

        $app->resolving(ThemeLocator::class, static function (ThemeLocator $locator): void {
            $locator->register('webx-ui/theme-default', dirname(__DIR__, 2).'/theme-default');
        });
    }

    protected function tearDown(): void
    {
        (new Filesystem)->deleteDirectory($this->root);

        parent::tearDown();
    }

    /** An icon as a save leaves it: the markup cleaned by the white list, then written. */
    protected function icon(string $name, string $svg = '<svg viewBox="0 0 24 24"><path d="M2 2h20v20H2z"/></svg>'): SiteIcon
    {
        $symbol = SvgSymbol::sanitize($svg, $name);

        return SiteIcon::query()->create([
            'name' => $name,
            'svg' => $symbol->document(),
            'view_box' => $symbol->viewBox,
        ]);
    }

    /** The theme's sprite, published the way sync does. */
    protected function publishThemeSprite(): void
    {
        $this->app->make(ThemeIcons::class)->publish();
        $this->app->forgetInstance(ThemeIcons::class);
    }
}
