<?php

declare(strict_types=1);

namespace WebxUi\Icons\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use WebxUi\Icons\IconsServiceProvider;
use WebxUi\Themes\SvgSymbol;

/**
 * An icon of the site (SITE_ICONS §4): a name the templates and the fields write, and the markup
 * {@see SvgSymbol} already cleaned — a document with its own viewBox.
 *
 * Saved or deleted, it builds the sprite again in the same request ({@see IconsServiceProvider}):
 * hundreds of icons take milliseconds, and a queue would leave dev without a worker behind.
 *
 * @property int $id
 * @property string $name
 * @property string $svg
 * @property string $view_box
 * @property string|null $source
 * @property string|null $license
 * @property string $hash
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class SiteIcon extends Model
{
    protected $table = 'icons';

    protected $fillable = ['name', 'svg', 'view_box', 'source', 'license', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        // Kept by the model rather than by whoever saves: a build compares it, and a hash that
        // disagreed with the markup would leave the sprite a build behind.
        static::saving(static function (SiteIcon $icon): void {
            $icon->hash = sha1($icon->svg);
        });
    }
}
