<?php

declare(strict_types=1);

namespace WebxUi\Icons;

use Illuminate\Support\ServiceProvider;
use WebxUi\Admin\Doctor\DoctorChecks;
use WebxUi\Admin\Snapshots\SnapshotTables;
use WebxUi\Cache\CacheGroups;
use WebxUi\Icons\Console\BuildCommand;
use WebxUi\Icons\Doctor\SiteIconsCheck;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Themes\Contracts\ExtraIcons;

/**
 * The site's own icons (SITE_ICONS): SVG in the table `icons`, drawn by `<x-theme::icon>` after
 * the theme's own from a sprite a build writes — so a page asks the database nothing about them.
 *
 * What keeps the sprite true to the table: a build on every save and delete, `webx:icons:build`
 * on the boot of a container and after a snapshot is restored, a page that finds the manifest
 * lost, and the doctor for a manifest left behind.
 */
class IconsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/webx-icons.php', 'webx-icons');

        $this->app->singleton(SiteIconFiles::class);
        $this->app->singleton(SiteIconsBuilder::class);

        // Read once a request, not once a process: a build in another worker writes a new one.
        $this->app->scoped(SiteIconManifest::class);
        $this->app->scoped(ExtraIcons::class, static fn ($app): SiteIconManifest => $app->make(SiteIconManifest::class));

        // Content: the icons move with webx:snapshot like a picture of the media library; the
        // sprite and the manifest do not — they are built where the rows land (§11).
        $this->callAfterResolving(SnapshotTables::class, static function (SnapshotTables $tables): void {
            $tables->content('icons');
            $tables->afterRestore('webx:icons:build');
        });

        $this->callAfterResolving(DoctorChecks::class, static function (DoctorChecks $checks): void {
            $checks->register(SiteIconsCheck::class);
        });
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $groups = $this->app->make(CacheGroups::class);
        $groups->declare(SiteIconsBuilder::GROUP);

        // Saved or deleted, the sprite follows in the same request (§5.3).
        $build = fn () => $this->app->make(SiteIconsBuilder::class)->build();
        SiteIcon::saved($build);
        SiteIcon::deleted($build);

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->commands([BuildCommand::class]);

        $this->publishes([
            __DIR__.'/../config/webx-icons.php' => config_path('webx-icons.php'),
        ], 'webx-icons-config');
    }
}
