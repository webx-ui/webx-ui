<?php

declare(strict_types=1);

return [
    'unknown' => 'No existe ninguna pantalla llamada :name.',
    'row' => 'Fila :number: :message',
    'row-shape' => 'Esta fila no es un conjunto de campos.',
    'row-unknown-key' => 'Esta fila no tiene el campo «:key». Una fila admite: :keys.',
    'icon-unknown' => 'Este conjunto no tiene el icono «:name». El conjunto tiene: :names.',
    'icon-source-unknown' => 'Este sitio no tiene el conjunto de iconos «:source».',
    'icon-group-theme' => 'Tema',
    'embed-source-unknown' => 'Este campo admite marcos de «:source», y el sitio no tiene ese servicio.',
    // The card a module's screen keeps for the fields a project patches in (`project-fields`).
    'project-fields' => 'Más',
    // The words of a list of records on a described screen; the core has English only.
    'repeater' => [
        'add' => 'Añadir',
        'remove' => 'Eliminar',
        'remove-question' => '¿Quitar esta fila?',
        'cancel' => 'Cancelar',
        'reorder' => 'Reordenar',
        'empty' => 'Aún no hay nada',
    ],
    'not-a-language-map' => ':field se traduce: envíe un valor por idioma, { "en": … }, no una sola lista.',
];
