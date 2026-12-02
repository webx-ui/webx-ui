<?php

declare(strict_types=1);

return [
    'unknown' => 'Экрана с именем :name нет.',
    'row' => 'Строка :number: :message',
    'row-shape' => 'Эта строка не набор полей.',
    'row-unknown-key' => 'В строке нет поля «:key». Строка принимает: :keys.',
    'icon-unknown' => 'В этом наборе нет иконки «:name». В наборе есть: :names.',
    'icon-source-unknown' => 'На сайте нет набора иконок «:source».',
    'icon-group-theme' => 'Тема',
    'embed-source-unknown' => 'Это поле принимает фреймы «:source», а такого сервиса на сайте нет.',
    // The card a module's screen keeps for the fields a project patches in (`project-fields`).
    'project-fields' => 'Дополнительно',
    // The words of a list of records on a described screen; the core has English only.
    'repeater' => [
        'add' => 'Добавить',
        'remove' => 'Удалить',
        'remove-question' => 'Удалить эту строку?',
        'cancel' => 'Отмена',
        'reorder' => 'Переместить',
        'empty' => 'Пока ничего нет',
    ],
    'not-a-language-map' => ':field переводится: пришлите значение для каждого языка, { "en": … }, а не один список.',
];
