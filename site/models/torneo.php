<?php

use Kirby\Cms\Page;

class TorneoPage extends Page
{
  /**
   * Returns leaderboard rows from this tournament's child player cards,
   * automatically calculating K/D and sorting by $sortBy (default: 'kd').
   */
  public function leaderboardRows(string $sortBy = 'kd'): array
  {
    $players = $this->children()->filterBy('intendedTemplate', 'giocatore');
    if ($players->isEmpty()) {
      return [];
    }

    $items = [];
    foreach ($players as $p) {
      $killNum   = (float)preg_replace('/[^0-9.]/', '', $p->kill()->or('0')->value());
      $deathNum  = (float)preg_replace('/[^0-9.]/', '', $p->death()->or('0')->value());
      $kdVal     = $deathNum > 0 ? ($killNum / $deathNum) : $killNum;

      $scoreStr  = $p->bestScore()->or('000.000')->value();
      $scoreNum  = (float)preg_replace('/[^0-9]/', '', $scoreStr);
      $dmgStr    = $p->damage()->or('00.000')->value();
      $dmgNum    = (float)preg_replace('/[^0-9]/', '', $dmgStr);
      $meleNum   = (float)preg_replace('/[^0-9.]/', '', $p->meleKill()->or('0')->value());
      $streakNum = (float)preg_replace('/[^0-9.]/', '', $p->streak()->or('0')->value());
      $accStr    = $p->acc()->or('00%')->value();
      $accNum    = (float)preg_replace('/[^0-9.]/', '', $accStr);
      $winNum    = (float)preg_replace('/[^0-9.]/', '', $p->win()->or('0')->value());

      $sortMap = [
        'kd'       => $kdVal,
        'score'    => $scoreNum,
        'kill'     => $killNum,
        'win'      => $winNum,
        'damage'   => $dmgNum,
        'streak'   => $streakNum,
        'meleKill' => $meleNum,
        'acc'      => $accNum,
      ];

      $items[] = [
        'rank'      => '',
        'player'    => $p->title()->value(),
        'kill'      => str_pad((string)(int)round($killNum), 2, '0', STR_PAD_LEFT),
        'death'     => str_pad((string)(int)round($deathNum), 2, '0', STR_PAD_LEFT),
        'kd'        => number_format($kdVal, 2, '.', ''),
        'bestScore' => $scoreStr,
        'meleKill'  => str_pad((string)(int)round($meleNum), 2, '0', STR_PAD_LEFT),
        'avgLife'   => $p->avgLife()->or('00:00')->value(),
        'streak'    => str_pad((string)(int)round($streakNum), 2, '0', STR_PAD_LEFT),
        'damage'    => $dmgStr,
        'acc'       => $accStr,
        'critAcc'   => $p->critAcc()->or('00%')->value(),
        'weapon'    => $p->weapon()->or('AK-47')->value(),
        'win'       => (string)(int)round($winNum),
        '_primary'  => $sortMap[$sortBy] ?? $kdVal,
        '_tiebreak' => $scoreNum,
      ];
    }

    usort($items, function ($a, $b) {
      if ($b['_primary'] !== $a['_primary']) {
        return $b['_primary'] <=> $a['_primary'];
      }
      return $b['_tiebreak'] <=> $a['_tiebreak'];
    });

    foreach ($items as $idx => &$item) {
      $item['rank'] = (string)($idx + 1);
      unset($item['_primary'], $item['_tiebreak']);
    }
    unset($item);

    return $items;
  }
}
