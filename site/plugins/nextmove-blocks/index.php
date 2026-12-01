<?php

Kirby::plugin('nextmove/blocks', [
    'api' => [
        'routes' => [
            [
                'pattern' => 'nextmove/header',
                'action' => function () {
                    $site = kirby()->site();
                    $logo = $site->logo()->toFile();
                    $menuItems = [];

                    foreach ($site->menu()->toStructure() as $item) {
                        $linkedPage = $item->page()->toPage();
                        if ($linkedPage) {
                            $menuItems[] = $item->label()->isNotEmpty()
                                ? $item->label()->value()
                                : $linkedPage->title()->value();
                        }
                    }

                    return [
                        'siteTitle' => $site->title()->value(),
                        'logoUrl'   => $logo ? $logo->url() : null,
                        'menuItems' => $menuItems,
                    ];
                },
            ],
        ],
    ],
]);
