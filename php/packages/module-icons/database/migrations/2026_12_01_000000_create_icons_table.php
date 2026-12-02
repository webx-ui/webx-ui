<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The site's own icons (SITE_ICONS §4). `svg` is the markup already cleaned — never what was
 * sent — so the sprite is built from it without trusting anybody; `hash` is its sha1, for a
 * build to tell what changed and a save to tell "the same again" without writing.
 *
 * `mediumText` for the markup: a cleaned icon is at most 32 KB by the default limits, which a
 * `TEXT` of 65 535 bytes would hold — until a site raises the limit in its config.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('icons', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 64)->unique();
            $table->mediumText('svg');
            $table->string('view_box', 64);
            $table->string('source', 191)->nullable();
            $table->string('license', 64)->nullable();
            $table->char('hash', 40);
            $table->foreignId('created_by')->nullable()->constrained('cms_users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('cms_users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('icons');
    }
};
