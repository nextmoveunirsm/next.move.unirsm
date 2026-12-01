<?php

require_once __DIR__ . '/fields/HeaderPreviewField.php';

Kirby::plugin('nextmove/blocks', [
    'fields' => [
        'nm-header-preview' => \NextMove\Fields\HeaderPreviewField::class,
    ],
]);
