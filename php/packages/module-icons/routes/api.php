<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use WebxUi\Icons\Http\Controllers\IconController;
use WebxUi\Icons\Panel\IconsModule;

/*
 * The section "Icons" (SITE_ICONS §9.2): reading is `icons.view`, every write `icons.manage` — the
 * same split as the tools `icons_*`.
 */
Route::prefix((string) config('webx-admin.api_path'))
    ->middleware(['webx.panel'])
    ->name('webx.icons.panel.')
    ->group(function (): void {
        Route::middleware('cms.can:'.IconsModule::VIEW)->group(function (): void {
            Route::get('icons', [IconController::class, 'index'])->name('index');
            Route::get('icons/{icon}', [IconController::class, 'show'])->whereNumber('icon')->name('show');
        });

        Route::middleware('cms.can:'.IconsModule::MANAGE)->group(function (): void {
            Route::post('icons', [IconController::class, 'store'])->name('store');
            // A word before the number: `preview` never reaches `{icon}`, which is numeric anyway.
            Route::post('icons/preview', [IconController::class, 'preview'])->name('preview');
            Route::put('icons/{icon}', [IconController::class, 'update'])->whereNumber('icon')->name('update');
            Route::delete('icons/{icon}', [IconController::class, 'destroy'])->whereNumber('icon')->name('destroy');
        });
    });
