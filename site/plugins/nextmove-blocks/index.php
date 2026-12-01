<?php

Kirby::plugin('nextmove/blocks', [
    'fields' => [
        'nm-header-preview' => [
            'props' => [
                'label' => function ($label = 'Anteprima Header') {
                    return $label;
                },
            ],
            'computed' => [
                'siteTitle' => function () {
                    return $this->model()->kirby()->site()->title()->value();
                },
                'logoUrl' => function () {
                    $logo = $this->model()->kirby()->site()->logo()->toFile();
                    return $logo ? $logo->url() : null;
                },
                'menuItems' => function () {
                    $items = [];
                    foreach ($this->model()->kirby()->site()->menu()->toStructure() as $item) {
                        $linkedPage = $item->page()->toPage();
                        if ($linkedPage) {
                            $items[] = $item->label()->isNotEmpty()
                                ? $item->label()->value()
                                : $linkedPage->title()->value();
                        }
                    }
                    return $items;
                },
            ],
            'save' => false,
        ],
    ],
]);
