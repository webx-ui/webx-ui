<?php

declare(strict_types=1);

namespace WebxUi\Icons\Usage;

/**
 * One place an icon stands in (SITE_ICONS §8.2): enough to name it in a refusal and to go and look.
 *
 * `kind` is what holds it — `block` (the content of an entity), `region` (a header or a footer),
 * `template` (the template of a block type), `setting`, `screen`; `live` and `draft` say which of
 * its two states has the icon, for what has both.
 */
final readonly class IconPlace
{
    public function __construct(
        public string $name,
        public string $kind,
        public string $model,
        public int|string|null $id,
        public ?string $title,
        public ?string $url,
        public ?string $field,
        public bool $live,
        public bool $draft,
    ) {}

    /**
     * @return array{kind: string, model: string, id: int|string|null, title: string|null, url: string|null, field: string|null, live: bool, draft: bool}
     */
    public function toArray(): array
    {
        return [
            'kind' => $this->kind,
            'model' => $this->model,
            'id' => $this->id,
            'title' => $this->title,
            'url' => $this->url,
            'field' => $this->field,
            'live' => $this->live,
            'draft' => $this->draft,
        ];
    }
}
