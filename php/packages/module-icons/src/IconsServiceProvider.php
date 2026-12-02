<?php

declare(strict_types=1);

namespace WebxUi\Icons;

use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Support\ServiceProvider;
use WebxUi\Admin\Doctor\DoctorChecks;
use WebxUi\Admin\Help\HelpRegistry;
use WebxUi\Admin\History\HistoryTypes;
use WebxUi\Admin\Icons\IconGroup;
use WebxUi\Admin\Icons\IconSets;
use WebxUi\Admin\ModuleRegistry;
use WebxUi\Admin\Screens\ScreenRegistry;
use WebxUi\Admin\Snapshots\SnapshotTables;
use WebxUi\Blocks\BlocksServiceProvider;
use WebxUi\Cache\CacheGroups;
use WebxUi\Icons\Checks\ShadowedIcons;
use WebxUi\Icons\Console\BuildCommand;
use WebxUi\Icons\Console\ImportCommand;
use WebxUi\Icons\Doctor\SiteIconsCheck;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\Panel\IconsModule;
use WebxUi\Icons\Usage\BlockFieldIcons;
use WebxUi\Icons\Usage\BlockTemplateIcons;
use WebxUi\Icons\Usage\IconUsage;
use WebxUi\Icons\Usage\RecordIcons;
use WebxUi\Icons\Usage\SettingIcons;
use WebxUi\Settings\SettingsServiceProvider;
use WebxUi\Themes\Contracts\ExtraIcons;
use WebxUi\Themes\Contracts\ThemeCheckPart;

/**
 * The site's own icons (SITE_ICONS): SVG in the table `icons`, drawn by `<x-theme::icon>` after
 * the theme's own from a sprite a build writes — so a page asks the database nothing about them.
 *
 * What keeps the sprite true to the table: a build on every save and delete, `webx:icons:build`
 * on the boot of a container and after a snapshot is restored, a page that finds the manifest
 * lost, and the doctor for a manifest left behind.
 *
 * Writes go through {@see SiteIconWriter} — the MCP tools `icons_*` and the panel's section `icons` —
 * and a used icon is found by the sources tagged {@see IconUsage::TAG}: the modules' records, the
 * settings, and the blocks' fields and templates where `webx-ui/module-blocks` is installed.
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

        // A site icon the theme took the name of is never drawn: webx:theme:check says so (§7).
        $this->app->tag([ShadowedIcons::class], ThemeCheckPart::TAG);

        // `source: "theme"` is whatever `<x-theme::icon>` prints, so a picker of the theme's icons
        // offers the site's under a heading of their own (decision 1) — from the manifest, no query.
        $this->callAfterResolving(IconSets::class, function (IconSets $sets): void {
            $sets->extend('theme', function (): IconGroup {
                $manifest = $this->app->make(SiteIconManifest::class);

                return new IconGroup('webx-icons::module.group-site', $manifest->names(), $manifest->url($this->app->make(UrlGenerator::class)));
            });
        });
    }

    public function boot(): void
    {
        $this->app->make(HelpRegistry::class)->directory(__DIR__.'/../resources/help');

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'webx-icons');
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        $this->app->make(ScreenRegistry::class)->register(SiteIcon::SCREEN, __DIR__.'/../resources/screens/form.json');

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

        $this->commands([BuildCommand::class, ImportCommand::class]);

        $this->publishes([
            __DIR__.'/../config/webx-icons.php' => config_path('webx-icons.php'),
        ], 'webx-icons-config');
    }

    /**
     * Where an icon stands (§8.2): the fields of the modules' records; the settings and the
     * content and templates of the blocks where those are installed — asked at boot, when every
     * provider has registered.
     */
    private function registerUsage(): void
    {
        // The records of the modules: a picker a project patches onto a form (§8.2, source 3).
        $this->app->tag([RecordIcons::class], IconUsage::TAG);

        // Saving such a record moves the counts. Asked once every provider has registered its
        // journal types — the list of the records — and before a request saves anything.
        $this->app->booted(function (): void {
            $models = RecordIcons::models($this->app->make(HistoryTypes::class));

            if ($models !== []) {
                $this->app->make(CacheGroups::class)->bumpOn(IconUsage::GROUP, ...$models);
            }
        });

        if (class_exists(SettingsServiceProvider::class) && $this->app->getProviders(SettingsServiceProvider::class) !== []) {
            $this->app->tag([SettingIcons::class], IconUsage::TAG);
        }

        if (class_exists(BlocksServiceProvider::class) && $this->app->getProviders(BlocksServiceProvider::class) !== []) {
            $this->app->tag([BlockFieldIcons::class, BlockTemplateIcons::class], IconUsage::TAG);
        }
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
