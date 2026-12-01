<?php

declare(strict_types=1);

namespace WebxUi\Icons;

use Illuminate\Support\ServiceProvider;
use WebxUi\Admin\Doctor\DoctorChecks;
use WebxUi\Admin\History\HistoryTypes;
use WebxUi\Admin\ModuleRegistry;
use WebxUi\Admin\Snapshots\SnapshotTables;
use WebxUi\Blocks\BlocksServiceProvider;
use WebxUi\Cache\CacheGroups;
use WebxUi\Icons\Console\BuildCommand;
use WebxUi\Icons\Doctor\SiteIconsCheck;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\Panel\IconsModule;
use WebxUi\Icons\Usage\BlockFieldIcons;
use WebxUi\Icons\Usage\BlockTemplateIcons;
use WebxUi\Icons\Usage\IconUsage;
use WebxUi\Themes\Contracts\ExtraIcons;

/**
 * The site's own icons (SITE_ICONS): SVG in the table `icons`, drawn by `<x-theme::icon>` after
 * the theme's own from a sprite a build writes — so a page asks the database nothing about them.
 *
 * What keeps the sprite true to the table: a build on every save and delete, `webx:icons:build`
 * on the boot of a container and after a snapshot is restored, a page that finds the manifest
 * lost, and the doctor for a manifest left behind.
 *
 * Writes go through {@see SiteIconWriter} — the MCP tools `icons_*` now, the panel's section next —
 * and a used icon is found by the sources tagged {@see IconUsage::TAG}: the blocks' fields and
 * templates where `webx-ui/module-blocks` is installed.
 */
class IconsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/webx-icons.php', 'webx-icons');

        $this->app->singleton(SiteIconFiles::class);
        $this->app->singleton(SiteIconsBuilder::class);
        $this->app->singleton(IconUsage::class);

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
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'webx-icons');

        $groups = $this->app->make(CacheGroups::class);
        $groups->declare(SiteIconsBuilder::GROUP);
        $groups->declare(IconUsage::GROUP, 'webx-icons::module.usage');

        $this->registerUsage();
        $this->registerHistory();

        $this->app->make(ModuleRegistry::class)->register($this->app->make(IconsModule::class));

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

    /**
     * Where an icon stands (§8.2): the content and the templates of the blocks, where the blocks
     * are installed — asked at boot, when every provider has registered.
     */
    private function registerUsage(): void
    {
        if (! class_exists(BlocksServiceProvider::class) || $this->app->getProviders(BlocksServiceProvider::class) === []) {
            return;
        }

        $this->app->tag([BlockFieldIcons::class, BlockTemplateIcons::class], IconUsage::TAG);
    }

    /** Who changed which icon and how — the markup before and after, whole (§4). */
    private function registerHistory(): void
    {
        $fields = [];

        foreach (['name', 'svg', 'source', 'license'] as $field) {
            $fields[$field] = 'webx-icons::module.fields.'.$field;
        }

        $this->app->make(HistoryTypes::class)->register(
            SiteIcon::TYPE,
            SiteIcon::class,
            fields: $fields,
            permission: IconsModule::VIEW,
            module: IconsModule::ID,
            label: 'webx-icons::module.icon',
        );
    }
}
