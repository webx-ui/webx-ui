<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use WebxUi\Admin\Versions\HasDraft;
use WebxUi\Admin\Versions\HasVersions;
use WebxUi\Blocks\HasBlocks;

/**
 * An entity with blocks, a draft and versions, the way a content module keeps them.
 *
 * @property int $id
 * @property string|null $title
 */
class Page extends Model
{
    use HasBlocks;
    use HasDraft;
    use HasVersions;

    protected $table = 'pages';

    protected $guarded = [];
}
