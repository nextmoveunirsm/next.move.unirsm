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
            [
                'pattern' => 'nextmove/tornei',
                'action' => function () {
                    $site = kirby()->site();
                    $torneiParent = $site->find('tornei');
                    $monthNames = [
                        1 => 'GEN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR',
                        5 => 'MAG', 6 => 'GIU', 7 => 'LUG', 8 => 'AGO',
                        9 => 'SET', 10 => 'OTT', 11 => 'NOV', 12 => 'DIC',
                    ];
                    $tiles = [];
                    if ($torneiParent && $torneiParent->children()->isNotEmpty()) {
                        foreach ($torneiParent->children() as $torneo) {
                            $month = strtoupper((string)$torneo->month()->value());
                            $year  = trim((string)$torneo->year()->value());
                            $rawDate = trim((string)$torneo->date()->value());
                            if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $rawDate, $m)) {
                                $month = $monthNames[(int)$m[2]] ?? ($month ?: 'MTH');
                                $year  = $m[3];
                            }
                            $tiles[] = [
                                'month' => $month ?: 'MTH',
                                'year'  => $year ?: '0000',
                                'slug'  => $torneo->slug(),
                                'id'    => $torneo->id(),
                            ];
                        }
                    }
                    return ['tiles' => $tiles];
                },
            ],
            [
                'pattern' => 'nextmove/riconoscimenti',
                'action' => function () {
                    $site = kirby()->site();
                    $ricParent = $site->find('riconoscimenti');
                    $metricKeys = ['kill', 'death', 'kd', 'score', 'meleKill', 'avgLife', 'streak', 'damage', 'acc', 'critAcc', 'win'];
                    $metricWinners = [];
                    $generale = $site->find('giocatori');
                    if ($generale && method_exists($generale, 'aggregatePlayers')) {
                        foreach ($metricKeys as $mKey) {
                            $rows = $generale->aggregatePlayers($mKey);
                            if (!empty($rows[0]['player'])) {
                                $metricWinners[$mKey] = strtoupper($rows[0]['player']);
                            }
                        }
                    }

                    $awards = [];
                    if ($ricParent && $ricParent->children()->isNotEmpty()) {
                        foreach ($ricParent->children() as $award) {
                            $img = $award->content()->get('image')->toFile() ?? $award->image();
                            $nickname = method_exists($award, 'winnerNickname')
                                ? $award->winnerNickname()
                                : strtoupper((string)$award->title()->value());
                            $label = method_exists($award, 'awardLabel')
                                ? $award->awardLabel()
                                : (string)$award->caption()->or($award->title())->value();
                            $awards[] = [
                                'slug'     => $award->slug(),
                                'id'       => $award->id(),
                                'metric'   => (string)$award->metric()->or('kill')->value(),
                                'title'    => $nickname,
                                'caption'  => $label,
                                'imageUrl' => $img ? $img->url() : null,
                            ];
                        }
                    }
                    return [
                        'awards'        => $awards,
                        'metricWinners' => $metricWinners,
                    ];
                },
            ],
        ],
    ],
]);
