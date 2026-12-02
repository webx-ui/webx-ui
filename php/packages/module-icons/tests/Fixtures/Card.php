<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use WebxUi\Admin\Screens\HasExtra;
use WebxUi\Admin\Versions\HasDraft;
use WebxUi\Admin\Versions\HasVersions;

/**
 * A module's record with a draft and versions, whose form a project patched: the fields it does not know land
 * in `extra`, the way every module keeps them.
 *
 * @property int $id
 * @property string|null $title
 */
class Card extends Model
{
    use HasDraft;
    use HasExtra;
    use HasVersions;

    public const string SCREEN = 'cards.form';

    protected $table = 'cards';

    protected $guarded = [];

    public function extraScreen(): string
    {
        return self::SCREEN;
    }
}
