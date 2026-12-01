<?php

declare(strict_types=1);

namespace WebxUi\Admin;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Contracts\Filesystem\Factory as FilesystemFactory;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Foundation\Http\Kernel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use WebxUi\Admin\Access\AccessPolicy;
use WebxUi\Admin\Backups\Backups;
use WebxUi\Admin\Cache\CacheModule;
use WebxUi\Admin\Cache\CacheReset;
use WebxUi\Admin\Cache\McpCacheModule;
use WebxUi\Admin\Categories\CategoriesType;
use WebxUi\Admin\Categories\CategorySources;
use WebxUi\Admin\Collections\CollectionSources;
use WebxUi\Admin\Console\BackupCommand;
use WebxUi\Admin\Console\BootCommand;
use WebxUi\Admin\Console\CachePruneCommand;
use WebxUi\Admin\Console\CacheResetCommand;
use WebxUi\Admin\Console\DemoCommand;
use WebxUi\Admin\Console\DoctorCommand;
use WebxUi\Admin\Console\HelpCommand;
use WebxUi\Admin\Console\InstallCommand;
use WebxUi\Admin\Console\MakeModuleCommand;
use WebxUi\Admin\Console\ModuleAddCommand;
use WebxUi\Admin\Console\ModulesCommand;
use WebxUi\Admin\Console\PanelCommand;
use WebxUi\Admin\Console\PruneHistoryCommand;
use WebxUi\Admin\Console\PruneUploadsCommand;
use WebxUi\Admin\Console\PruneVersionsCommand;
use WebxUi\Admin\Console\SetupCommand;
use WebxUi\Admin\Console\SnapshotCommand;
use WebxUi\Admin\Console\SnapshotRestoreCommand;
use WebxUi\Admin\Contracts\AssetDownloads;
use WebxUi\Admin\Contracts\AssetUrls;
use WebxUi\Admin\Contracts\BrandingSource;
use WebxUi\Admin\Contracts\HasPermissions;
use WebxUi\Admin\Contracts\SiteUrls;
use WebxUi\Admin\Demo\DemoLedger;
use WebxUi\Admin\Doctor\DoctorChecks;
use WebxUi\Admin\Editing\EditedRecords;
use WebxUi\Admin\Editing\Presence;
use WebxUi\Admin\Editing\Purged;
use WebxUi\Admin\Editing\RecordEvents;
use WebxUi\Admin\Events\StoredContentRewritten;
use WebxUi\Admin\Gate\CloseSite;
use WebxUi\Admin\Gate\KeepOutOfSearch;
use WebxUi\Admin\Gate\Openings;
use WebxUi\Admin\Help\HelpRegistry;
use WebxUi\Admin\Help\Mcp\HelpModule;
use WebxUi\Admin\History\HistoryContext;
use WebxUi\Admin\History\HistoryTypes;
use WebxUi\Admin\History\Journal;
use WebxUi\Admin\History\Mcp\HistoryModule;
use WebxUi\Admin\Http\Middleware\HistorySource;
use WebxUi\Admin\Http\Middleware\RequireVisitor;
use WebxUi\Admin\Icons\IconSet;
use WebxUi\Admin\Icons\IconSets;
use WebxUi\Admin\Links\LinkSources;
use WebxUi\Admin\Links\LinkUrls;
use WebxUi\Admin\Links\RoutingSiteUrls;
use WebxUi\Admin\Manifest\ManifestBuilder;
use WebxUi\Admin\Notes\NoteTypes;
use WebxUi\Admin\Panel\SystemSections;
use WebxUi\Admin\Relations\RelationTargets;
use WebxUi\Admin\Screens\Embeds;
use WebxUi\Admin\Screens\FieldTypes;
use WebxUi\Admin\Screens\ScreenRegistry;
use WebxUi\Admin\Screens\Types\BooleanType;
use WebxUi\Admin\Screens\Types\CascaderType;
use WebxUi\Admin\Screens\Types\CodeType;
use WebxUi\Admin\Screens\Types\CollectionType;
use WebxUi\Admin\Screens\Types\ColorType;
use WebxUi\Admin\Screens\Types\DateRangeType;
use WebxUi\Admin\Screens\Types\DateType;
use WebxUi\Admin\Screens\Types\EmbedType;
use WebxUi\Admin\Screens\Types\IconType;
use WebxUi\Admin\Screens\Types\InstantType;
use WebxUi\Admin\Screens\Types\LinkType;
use WebxUi\Admin\Screens\Types\NumberType;
use WebxUi\Admin\Screens\Types\OptionListType;
use WebxUi\Admin\Screens\Types\OptionType;
use WebxUi\Admin\Screens\Types\RateType;
use WebxUi\Admin\Screens\Types\RelationsType;
use WebxUi\Admin\Screens\Types\RepeaterType;
use WebxUi\Admin\Screens\Types\RichTextType;
use WebxUi\Admin\Screens\Types\SliderType;
use WebxUi\Admin\Screens\Types\SlugType;
use WebxUi\Admin\Screens\Types\StringType;
use WebxUi\Admin\Screens\Types\TagsType;
use WebxUi\Admin\Screens\Types\TimeType;
use WebxUi\Admin\Screens\Types\TreeSelectType;
use WebxUi\Admin\Shortcodes\Shortcodes;
use WebxUi\Admin\SiteBar\EntityLink;
use WebxUi\Admin\SiteBar\Insertion;
use WebxUi\Admin\SiteBar\Loader;
use WebxUi\Admin\SiteBar\SiteBar;
use WebxUi\Admin\Snapshots\SnapshotTables;
use WebxUi\Admin\Support\Ownership;
use WebxUi\Admin\Support\Parts;
use WebxUi\Admin\Uploads\FreeSpace;
use WebxUi\Admin\Uploads\UploadPurposes;
use WebxUi\Admin\Uploads\Uploads;
use WebxUi\Admin\Visitors\NullVisitors;
use WebxUi\Admin\Visitors\Visitors;
use WebxUi\Cache\CacheGroups;
use WebxUi\Cache\CacheServiceProvider;
use WebxUi\Localization\Locales;
use WebxUi\Localization\Translations\DictionaryBuilder;
use WebxUi\Mcp\Contracts\ProvidesMcpTools;
use WebxUi\Routing\SiteUrl;
use WebxUi\Themes\ThemeIcons;

class AdminServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/webx-admin.php', 'webx-admin');

        // One registry for the request: modules register into it from their own providers,
        // and the manifest reads whatever is there by the time a request arrives.
        $this->app->singleton(ModuleRegistry::class);

        // Whether somebody may do something, answered in one place for every door (WEBX_UI_PERMISSIONS.md §4).
        $this->app->singleton(AccessPolicy::class);

        // Same for screens and the field types they are written in: modules and the project
        // add theirs from `boot()`, and the endpoints read the sum.
        $this->app->singleton(ScreenRegistry::class);

        // The directories of help: modules and the project add theirs from `boot()` as well, and
        // the parts of a key are put together when somebody opens it (WEBX_UI_PANEL_HELP.md §2).
        $this->app->singleton(HelpRegistry::class);

        // The drafted records an open editor keeps watch over, and who has them open.
        $this->app->singleton(EditedRecords::class);

        // Who is signed in on the site: nobody, until a visitors module binds its own. `If`, so
        // that a module whose provider happens to run first keeps its binding.
        $this->app->singletonIf(Visitors::class, NullVisitors::class);
        $this->app->singleton(Presence::class);

        // Which records have notes. A register rather than the morph map alone, because the
        // type comes out of an address and must not be able to name anything else.
        $this->app->singleton(NoteTypes::class);

        // What this panel can link to (§3 of the menu spec). A singleton for the same reason as
        // the two above: content modules register into it from their own providers.
        $this->app->singleton(LinkSources::class);

        // Which model's categories a `wx-categories` field is about, by the path they answer at.
        $this->app->singleton(CategorySources::class);

        // The services a `wx-embed` field takes frames of, filled by the packages that print them.
        $this->app->singleton(Embeds::class);

        // The records modules offer to show as blocks (§3 of the FAQ spec), by the key a
        // `wx-collection` field names them with. Filled from providers, like the two above.
        $this->app->singleton(CollectionSources::class);

        // What records can be related to (§3.3 of the recipes spec), by the key the rows name
        // them with. Filled from providers, like the three above.
        $this->app->singleton(RelationTargets::class);

        // What the password over a site in testing lets through. A singleton because the
        // packages that answer where the panel's browser has to reach add their own from boot.
        $this->app->singleton(Openings::class);

        // What modules add to `webx:doctor` after the frame's own checks.
        $this->app->singleton(DoctorChecks::class);

        // The cache groups and their versions (WEBX_UI_CACHE.md) are `webx-ui/cache`'s: registered
        // here as well as by discovery, so that the registry is one singleton before any provider
        // — this one, a module's, a test's list — declares a group into it.
        $this->app->register(CacheServiceProvider::class);

        // Whose `storage` it is: what a command run as root hands its files back to.
        $this->app->bind(Ownership::class, static fn (): Ownership => new Ownership(storage_path()));

        // The shortcodes content may hold: the site registers its own from its provider, the
        // settings section adds the ones the panel defines, and every module that prints text
        // reads the same registry.
        $this->app->singleton(Shortcodes::class);

        // The panel on the site: which records it can name, filled from every section's
        // provider like the registers above, and its script, read and hashed once a process.
        $this->app->singleton(SiteBar::class);
        // Asked by the renderer for every block it prints; the decision itself lives on the request.
        $this->app->singleton(Insertion::class);
        $this->app->singleton(Loader::class);

        // The language prefix, when there is an address registry to ask. Behind `class_exists`
        // because the frame does not require `webx-ui/routing` — a panel of settings and
        // administrators has no addresses at all — and a path is then handed on as written.
        if (class_exists(SiteUrl::class)) {
            $this->app->singleton(SiteUrls::class, RoutingSiteUrls::class);
        }

        $this->app->bind(LinkUrls::class, static fn ($app): LinkUrls => new LinkUrls(
            $app->make(LinkSources::class),
            $app->make(Locales::class),
            $app->bound(SiteUrls::class) ? $app->make(SiteUrls::class) : null,
            $app->bound(AssetDownloads::class) ? $app->make(AssetDownloads::class) : null,
        ));

        // The sets a `wx-icon-picker` may name in `props.source`. `theme` is the icons of the site's
        // theme chain, behind `class_exists` like the addresses above: the frame does not require
        // `webx-ui/themes`, and a site without it has no theme icons to offer.
        $this->app->singleton(IconSets::class, static function ($app): IconSets {
            $sets = new IconSets;

            if (class_exists(ThemeIcons::class)) {
                $sets->register('theme', static function () use ($app): IconSet {
                    if (! $app->bound(ThemeIcons::class)) {
                        return new IconSet([]);
                    }

                    $icons = $app->make(ThemeIcons::class);

                    return new IconSet($icons->names(), $icons->url($app->make(UrlGenerator::class)));
                }, 'webx-admin::screens.icon-group-theme');
            }

            return $sets;
        });

        $this->app->singleton(FieldTypes::class, static function ($app): FieldTypes {
            $types = new FieldTypes;

            $types->register('wx-input', new StringType(2000));
            $types->register('wx-textarea', new StringType);
            $types->register('wx-input-number', new NumberType);
            $types->register('wx-switch', new BooleanType);
            $types->register('wx-checkbox', new BooleanType);
            $types->register('wx-select', new OptionType);
            $types->register('wx-radio-group', new OptionType);
            $types->register('wx-date-picker', new DateType);
            $types->register('wx-color-picker', new ColorType);
            $types->register('wx-checkbox-group', new OptionListType);
            $types->register('wx-segmented', new OptionType);
            $types->register('wx-slider', new SliderType);
            $types->register('wx-rate', new RateType);
            $types->register('wx-time-picker', new TimeType);
            $types->register('wx-date-time-picker', new InstantType);
            $types->register('wx-date-range-picker', new DateRangeType);
            $types->register('wx-tags-input', new TagsType);
            // Free text with suggestions beside it: the suggestions are help, not a list to pick from.
            $types->register('wx-autocomplete', new StringType(2000));
            // A name from the icon set: the panel's, which the server does not know, or the one the
            // node names — the theme's, a list — which it holds a new name to.
            $types->register('wx-icon-picker', new IconType($app->make(IconSets::class)));
            $types->register('wx-code-editor', new StringType);
            // A service's frame — Google Maps' "Embed a map" — pasted as code, kept as its address.
            $types->register('wx-embed', new EmbedType($app->make(Embeds::class)));
            // The address part of a category (`categoryLinks()` modules): drawn with the module's
            // prefix in front of it by the panel, checked for its shape here.
            $types->register('wx-category-slug', new SlugType);
            // The same for a record of a module with a flat prefix (a service): one field for
            // every module after the blog, rather than a `wx-<module>-slug` in each.
            $types->register('wx-slug', new SlugType);
            // A machine name typed by hand — a code of a status, of a label: brought to its shape
            // as it is typed and as it is saved, never refused for it (#125).
            $types->register('wx-code', new CodeType($app->make(Locales::class)));
            // The categories a record is in. Which table is the node's `source`, registered by
            // the module that owns it — the same string the panel asks for the list at.
            $types->register('wx-categories', new CategoriesType($app->make(CategorySources::class)));
            // Which records of a module a block shows. Kept as the choice, read on the site as
            // the records themselves — by the module that has them.
            $types->register('wx-collection', new CollectionType(
                $app->make(CollectionSources::class),
                $app->make(CategorySources::class),
                $app->make(Locales::class),
                $app->make(RelationTargets::class),
            ));
            // Records of another module this one points at; a target nobody registered takes the
            // field off the screen.
            $types->register('wx-relations', new RelationsType($app->make(RelationTargets::class)));

            $types->register('wx-cascader', new CascaderType);
            $types->register('wx-tree-select', new TreeSelectType);
            $types->register('wx-transfer', new OptionListType('items'));
            // The library is a module's, not the panel's — a site with no file manager has
            // nothing to ask where a picture lives, and the type then leaves addresses alone.
            $types->register('wx-rich-text', new RichTextType(
                $app->bound(AssetUrls::class) ? $app->make(AssetUrls::class) : null,
            ));

            // A link: the entity or the path, never the address. The picker behind it is the
            // panel's own, and the sections in it are whatever the content modules registered.
            $types->register('wx-link', new LinkType(
                $app->make(LinkSources::class),
                $app->make(LinkUrls::class),
            ));

            // The repeater checks and casts its items with the other types, so it is handed
            // the registry it is being put into.
            $types->register('wx-repeater', new RepeaterType(
                $types,
                $app->make(Locales::class),
                $app->make(ValidationFactory::class),
            ));

            return $types;
        });

        $this->registerHistory();

        // What a chunked upload may be for, filled from providers like the journal's types; the
        // pieces themselves go to the local disk whatever the site's default one is, because
        // they are appended to, and a cloud disk has no append.
        $this->app->singleton(UploadPurposes::class);
        $this->app->singleton(FreeSpace::class);
        $this->app->singleton(Uploads::class, static fn ($app): Uploads => new Uploads(
            $app->make('config'),
            $app->make(UploadPurposes::class),
            $app->make(FreeSpace::class),
            $app->storagePath('app'.DIRECTORY_SEPARATOR.'uploads'),
        ));

        // The backup directory has no state anywhere else, so this holds no state either: it
        // is a singleton to be injectable by name, not because it remembers anything.
        $this->app->singleton(Backups::class);

        // Which table travels between stands: filled by every package from its own provider,
        // the way the notes' and the history's registers are.
        $this->app->singleton(SnapshotTables::class);

        // One journal for the run, shared by every module that seeds into it. The path is
        // fixed rather than configurable: it is a file two commands pass between them, and a
        // site that moved it would gain nothing and lose the answer to "where is it".
        $this->app->singleton(DemoLedger::class, static fn ($app): DemoLedger => new DemoLedger(
            $app->make(Filesystem::class),
            $app->make(FilesystemFactory::class),
            $app->storagePath('app/webx-demo.json'),
        ));

        $this->app->bind(
            ManifestBuilder::class,
            static fn ($app): ManifestBuilder => new ManifestBuilder(
                $app->make(ModuleRegistry::class),
                $app->make('config'),
                $app->make(Locales::class),
                $app->make(ScreenRegistry::class),
                $app->make(Backups::class),
                // Optional on purpose: a site without `module-settings` has nowhere to put a
                // logo, and the frame must not require the section that holds one.
                $app->bound(BrandingSource::class) ? $app->make(BrandingSource::class) : null,
                // The language prefix of the site's home, when there is a registry to ask.
                $app->bound(SiteUrls::class) ? $app->make(SiteUrls::class) : null,
                $app->make(CacheGroups::class),
                $app->make(DictionaryBuilder::class),
                $app->make(AccessPolicy::class),
                $app->make(HelpRegistry::class),
            ),
        );
    }

    public function boot(): void
    {
        $this->app->make(HelpRegistry::class)->directory(__DIR__.'/../resources/help');

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'webx-admin');
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'webx-admin');
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->registerDraftMacro();
        $this->registerCategoryMacros();
        $this->registerPartDirective();
        $this->registerShortcodeDirectives();
        $this->registerVisitorDirectives();
        $this->registerBackupSchedule();
        $this->registerHistorySchedule();
        $this->registerUploadsSchedule();
        $this->registerCache();
        $this->registerCacheSchedule();
        $this->registerGate();
        $this->registerPurgedAnswer();
        $this->registerSiteBar();
        SystemSections::register($this->app->make('config'));

        $router = $this->app->make('router');
        $router->aliasMiddleware('webx.history', HistorySource::class);
        $router->aliasMiddleware('webx.visitor', RequireVisitor::class);

        // What every module's own panel API sits behind. One name rather than a list each
        // module copies: the copies were how `webx.history` went missing from them, and saves
        // made in the panel were journalled as `api` with nobody behind them. `webx.history`
        // goes last, after `cms.auth` has made the administrator the request's user.
        $router->middlewareGroup('webx.panel', ['web', 'webx.panel-locale', 'cms.auth', 'webx.history']);

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/webx-admin.php' => config_path('webx-admin.php'),
        ], 'webx-admin-config');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/webx-admin'),
        ], 'webx-admin-views');

        // Publishing these is how a site adds a language the package never shipped, or
        // disagrees with a word in one it did.
        $this->publishes([
            __DIR__.'/../lang' => lang_path('vendor/webx-admin'),
        ], 'webx-admin-lang');

        $this->commands([
            BackupCommand::class,
            BootCommand::class,
            CachePruneCommand::class,
            CacheResetCommand::class,
            DemoCommand::class,
            DoctorCommand::class,
            HelpCommand::class,
            InstallCommand::class,
            MakeModuleCommand::class,
            ModuleAddCommand::class,
            ModulesCommand::class,
            PanelCommand::class,
            PruneHistoryCommand::class,
            PruneUploadsCommand::class,
            PruneVersionsCommand::class,
            SetupCommand::class,
            SnapshotCommand::class,
            SnapshotRestoreCommand::class,
        ]);
    }

    /**
     * A save or a publication of a record somebody deleted for good answers 410 with who did it,
     * the same as the heartbeat, instead of a 404 the editor cannot tell from a typo in an id.
     *
     * Every module's endpoint finds its record by route binding or `findOrFail`, and both end in
     * a `ModelNotFoundException` that still names the model and the key — enough to look the
     * purge up without each module learning to. Only for JSON: a site's page stays a 404.
     */
    private function registerPurgedAnswer(): void
    {
        $this->callAfterResolving(ExceptionHandler::class, function (ExceptionHandler $handler): void {
            if (! method_exists($handler, 'renderable')) {
                return;
            }

            $handler->renderable(function (NotFoundHttpException $e, Request $request): ?JsonResponse {
                $missing = $e->getPrevious();

                if (! $missing instanceof ModelNotFoundException || ! $request->expectsJson()) {
                    return null;
                }

                $ids = $missing->getIds();
                $id = is_array($ids) && count($ids) === 1 ? reset($ids) : null;

                if (! is_int($id) && ! is_string($id)) {
                    return null;
                }

                $purged = $this->app->make(RecordEvents::class)->purged($missing->getModel(), $id);

                return $purged === null ? null : Purged::answer($purged);
            });
        });
    }

    /**
     * The panel on the site (WEBX_UI_SITE_BAR.md): the «Page» tab, which the frame answers for
     * itself, and the script put before `</body>` of an administrator's page.
     *
     * A listener of its own rather than a part of the theme's or the widgets' finishing: a site
     * with neither gets the bar all the same. `RequestHandled` comes after every middleware, so
     * nothing the site does to a page afterwards can see the script — and nothing before it can
     * see the decision, which is why a visitor's response is never touched at all.
     */
    private function registerSiteBar(): void
    {
        $bar = $this->app->make(SiteBar::class);

        $bar->section('page', static fn (HasPermissions $user, ?Model $entity, ?EntityLink $link): bool => $bar->mayOpen($user, $entity, $link));

        $this->app->make(Dispatcher::class)->listen(RequestHandled::class, function (RequestHandled $event): void {
            $this->app->make(Insertion::class)->apply($event->request, $event->response);
        });
    }

    /**
     * The nightly dump, put on the schedule by the package rather than by the site.
     *
     * A backup nobody remembered to schedule is the ordinary way to have no backup, so the
     * default is on and the site turns it off rather than on. What the site does have to
     * supply is the system cron behind `schedule:run` — there is no way to do that from here,
     * and the panel's own line is what notices when it is missing.
     *
     * `callAfterResolving` because the scheduler is built on the first console command that
     * needs one: asking for it here would build it during boot, before the application has
     * finished deciding what it is.
     */
    private function registerBackupSchedule(): void
    {
        $this->callAfterResolving(Schedule::class, function (Schedule $schedule): void {
            $backups = $this->app->make(Backups::class);

            if (! $backups->enabled()) {
                return;
            }

            $schedule->command(BackupCommand::class)
                ->dailyAt($backups->at())
                // Two web servers behind one database would otherwise dump it twice a night.
                ->onOneServer()
                ->withoutOverlapping();
        });
    }

    /**
     * The journal of who changed what (WEBX_UI_HISTORY.md).
     *
     * The context is scoped: it is who is acting in this request, and a worker serves the next
     * one as somebody else. The register is a singleton filled from providers, like the notes'.
     *
     * The panel's API group gets `webx.history` at its end — after whatever authenticates, so
     * that the administrator is known by then. On `booting`, because `webx-ui/module-auth`
     * replaces the whole group from its `register()`: every `register()` has run by then, and
     * no route has been declared yet.
     *
     * The agent's tools are a module of their own, registered the moment a first type is: a
     * panel that keeps no journal offers no tools to read one, and a site without
     * `webx-ui/mcp` does not load the class at all.
     */
    private function registerHistory(): void
    {
        $this->app->scoped(HistoryContext::class);

        $this->app->singleton(HistoryTypes::class, static fn ($app): HistoryTypes => new HistoryTypes(
            static function () use ($app): void {
                $modules = $app->make(ModuleRegistry::class);

                if (interface_exists(ProvidesMcpTools::class) && ! $modules->has('history')) {
                    $modules->register($app->make(HistoryModule::class));
                }
            },
        ));

        $this->app->singleton(Journal::class);

        $this->app->booting(function (): void {
            $config = $this->app->make('config');
            $group = (array) $config->get('webx-admin.api_middleware', []);

            if (! in_array('webx.history', $group, true)) {
                $config->set('webx-admin.api_middleware', [...$group, 'webx.history']);
            }
        });
    }

    /**
     * The daily trim of the journal, put on the schedule by the package like the backup: a
     * journal nobody remembered to trim is most of the database two years later.
     */
    private function registerHistorySchedule(): void
    {
        $this->callAfterResolving(Schedule::class, function (Schedule $schedule): void {
            $config = $this->app->make('config');

            if (! $config->get('webx-admin.history.enabled', true)) {
                return;
            }

            $schedule->command(PruneHistoryCommand::class)
                ->dailyAt((string) $config->get('webx-admin.history.prune_at', '03:40'))
                ->onOneServer()
                ->withoutOverlapping();
        });
    }

    /**
     * The groups every site has (WEBX_UI_CACHE.md §2.1) and the section «System → Cache» with its
     * reset. The languages, the addresses and the theme are declared, with their models, by the
     * libraries that own them — `localization`, `routing`, `themes` — which do not know the panel;
     * the frame gives them the words the screen shows (the first title given stays, whoever came
     * first), and owns `screens`. The module is the one with the agent's tool where `webx-ui/mcp`
     * is installed; the frame does not require it.
     */
    private function registerCache(): void
    {
        $groups = $this->app->make(CacheGroups::class);

        $groups->declare(CacheGroups::LOCALES, 'webx-admin::cache.group-locales');
        $groups->declare(CacheGroups::ROUTES, 'webx-admin::cache.group-routes');
        $groups->declare(CacheGroups::SCREENS, 'webx-admin::cache.group-screens');
        $groups->declare(CacheGroups::THEME, 'webx-admin::cache.group-theme');

        // A rewrite of stored content — paths of optimised images — touches rows of every module
        // without a single model event: everything built from them is stale at once.
        $this->app->make(Dispatcher::class)->listen(StoredContentRewritten::class, static function () use ($groups): void {
            $groups->bumpAll();
        });

        $this->app->make(HistoryTypes::class)->register(
            CacheReset::TYPE,
            fields: ['groups' => 'webx-admin::cache.history-groups'],
            permission: [CacheModule::VIEW, CacheModule::RESET],
            module: CacheModule::ID,
            label: 'webx-admin::cache.title',
        );

        $this->app->make(ModuleRegistry::class)->register(
            interface_exists(ProvidesMcpTools::class)
                ? $this->app->make(McpCacheModule::class)
                : $this->app->make(CacheModule::class),
        );

        // The help for an agent: the frame does not require `webx-ui/mcp`, and nothing loads the
        // class without it. Help has no page, so this is a module for its tools alone.
        if (interface_exists(ProvidesMcpTools::class)) {
            $this->app->make(ModuleRegistry::class)->register($this->app->make(HelpModule::class));
        }
    }

    /**
     * The hourly sweep of the `database` cache store: Laravel deletes an expired row only when
     * it is asked for, and an entry under a version nobody reads any more is never asked for.
     * On any other store the command is a no-op and says so.
     */
    private function registerCacheSchedule(): void
    {
        $this->callAfterResolving(Schedule::class, function (Schedule $schedule): void {
            $schedule->command(CachePruneCommand::class)
                ->hourly()
                ->onOneServer()
                ->withoutOverlapping();
        });
    }

    /**
     * The hourly sweep of abandoned chunked uploads. Hourly rather than nightly: an abandoned
     * upload can be gigabytes, and a day's worth of them is how a disk fills up.
     */
    private function registerUploadsSchedule(): void
    {
        $this->callAfterResolving(Schedule::class, function (Schedule $schedule): void {
            $schedule->command(PruneUploadsCommand::class)
                ->hourly()
                ->onOneServer()
                ->withoutOverlapping();
        });
    }

    /**
     * The password over a site in testing, as global middleware: an address with no route never
     * reaches a group, and a gate that lets every 404 through is not a gate (see `CloseSite`).
     *
     * Pushed whether or not it is switched on — it reads the switch per request and steps aside
     * when it is off — so that turning it on is an `.env` line and a `config:cache`, not a deploy.
     * On `booted`, because resolving the HTTP kernel copies its groups over the router's.
     */
    private function registerGate(): void
    {
        $this->app->booted(function (): void {
            $kernel = $this->app->make(HttpKernel::class);

            if ($kernel instanceof Kernel) {
                $kernel->pushMiddleware(CloseSite::class);
                // Read per request too: a site that goes public is an `.env` line, not a deploy.
                $kernel->pushMiddleware(KeepOutOfSearch::class);
            }
        });
    }

    /**
     * `@webxPart('recipe-card', ['card' => $card], 'webx-recipes::partials.card')` — a module's
     * call of a component it declared, that falls back to the module's partial ({@see Parts}).
     * Registered here because every module has this package and not every site has blocks.
     * `@webxPartAssets` is its head: the styles and script those parts brought.
     */
    private function registerPartDirective(): void
    {
        Blade::directive('webxPart', static function (string $expression): string {
            // The class name from `::class` rather than typed out: the compiled string has to
            // carry the namespace separators intact.
            return sprintf('<?php echo \%s::render(%s); ?>', Parts::class, $expression);
        });

        Blade::directive('webxPartAssets', static function (): string {
            return sprintf('<?php echo \%s::assets(); ?>', Parts::class);
        });
    }

    /**
     * Shortcodes in a site's own templates, for the fields a block does not print:
     * `@shortcodes($text)` prints an editor's text escaped, with the shortcodes as HTML;
     * `@shortcodesIn($html)` replaces them inside HTML that is already trusted (a rich text
     * field); `@shortcodesPlain($text)` prints the text, escaped — for an attribute, a `<title>`,
     * an `alt`.
     */
    private function registerShortcodeDirectives(): void
    {
        Blade::directive('shortcodes', static fn (string $expression): string => sprintf('<?php echo app(\%s::class)->html(%s); ?>', Shortcodes::class, $expression));
        Blade::directive('shortcodesIn', static fn (string $expression): string => sprintf('<?php echo app(\%s::class)->htmlIn(%s); ?>', Shortcodes::class, $expression));
        Blade::directive('shortcodesPlain', static fn (string $expression): string => sprintf('<?php echo e(app(\%s::class)->plain(%s)); ?>', Shortcodes::class, $expression));
    }

    /**
     * `@visitor … @endvisitor` and `@visitorVerified … @endvisitorVerified` (both with `@else`) —
     * for a part of a page that is not cached whole: a cached page prints nothing personal, and a
     * visitors module shows its parts by a script instead.
     */
    private function registerVisitorDirectives(): void
    {
        Blade::if('visitor', fn (): bool => $this->app->make(Visitors::class)->current() !== null);
        Blade::if('visitorVerified', fn (): bool => $this->app->make(Visitors::class)->current()?->verified === true);
    }

    /**
     * `$table->draft()` — the two columns `HasDraft` reads: the draft itself and when the
     * entity was last published — so a migration says what it adds rather than how.
     */
    private function registerDraftMacro(): void
    {
        if (! Blueprint::hasMacro('draft')) {
            Blueprint::macro('draft', function (string $column = 'draft', string $publishedAt = 'published_at'): void {
                /** @var Blueprint $this */
                $this->json($column)->nullable();
                $this->timestamp($publishedAt)->nullable();
            });
        }

        if (! Blueprint::hasMacro('dropDraft')) {
            Blueprint::macro('dropDraft', function (string $column = 'draft', string $publishedAt = 'published_at'): void {
                /** @var Blueprint $this */
                $this->dropColumn([$column, $publishedAt]);
            });
        }
    }

    /**
     * `$table->category()` and `$table->categoryLinks()` — the columns every module's categories
     * have, and the link table with both orders in it (§3.2 of the services spec). A module adds
     * what only its categories have (a cover, an introduction) beside the macro.
     */
    private function registerCategoryMacros(): void
    {
        if (! Blueprint::hasMacro('category')) {
            Blueprint::macro('category', function (): void {
                /** @var Blueprint $this */
                // Translatable. A category without addresses leaves the slug empty.
                $this->json('title')->nullable();
                $this->json('slug')->nullable();
                $this->integer('position')->default(0);
                $this->boolean('is_visible')->default(true);
                // The fields a project patched onto the category's screen (`HasExtra`).
                $this->json('extra')->nullable();
                $this->softDeletes();
                $this->timestamps();

                $this->index('position');
            });
        }

        if (! Blueprint::hasMacro('categoryLinks')) {
            Blueprint::macro('categoryLinks', function (string $item, string $categories, ?string $items = null): void {
                /** @var Blueprint $this */
                $this->foreignId($item.'_id')->constrained($items ?? Str::plural($item))->cascadeOnDelete();
                $this->foreignId('category_id')->constrained($categories)->cascadeOnDelete();

                // The order of the categories on the item; the first one is the main one.
                $this->integer('position')->default(0);
                // The place of the item inside the category, for a list dragged with a filter on.
                $this->integer('item_position')->default(0);

                $this->unique([$item.'_id', 'category_id']);
                $this->index(['category_id', 'item_position']);
            });
        }
    }
}
