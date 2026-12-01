<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use WebxUi\Admin\Versions\HasDraft;
use WebxUi\Blocks\HasBlocks;

/**
 * An entity with blocks and a draft, the way a content module keeps them.
 *
 * @property int $id
 * @property string|null $title
 */
class Page extends Model
{
    use HasBlocks;
    use HasDraft;

    protected $table = 'pages';

    protected $guarded = [];
}
