<?php

use Kirby\Cms\Page;
use Kirby\Cms\Pages;
use Kirby\Toolkit\Str;

class GiocatoriGeneralePage extends Page
{
  /**
   * Automatically scans ALL tournaments inside `tornei` and aggregates
   * every participating player, averaging all scores/metrics when a player
   * participated in multiple tournaments.
   */
  public function aggregatePlayers(string $sortBy = 'kd'): array
  {
    $torneiParent = $this->site()->find('tornei');
    if (!$torneiParent) {
      return [];
    }

    $grouped = [];

    foreach ($torneiParent->children() as $torneo) {
      $players = $torneo->children()->filterBy('intendedTemplate', 'giocatore');
      foreach ($players as $p) {
        $displayName = trim($p->title()->value());
        if ($displayName === '') {
          continue;
        }
        $key = mb_strtolower($displayName, 'UTF-8');

        $killNum   = (float)preg_replace('/[^0-9.]/', '', $p->kill()->or('0')->value());
        $deathNum  = (float)preg_replace('/[^0-9.]/', '', $p->death()->or('0')->value());
        $scoreNum  = (float)preg_replace('/[^0-9]/', '', $p->bestScore()->or('0')->value());
        $meleNum   = (float)preg_replace('/[^0-9.]/', '', $p->meleKill()->or('0')->value());
        $streakNum = (float)preg_replace('/[^0-9.]/', '', $p->streak()->or('0')->value());
        $dmgNum    = (float)preg_replace('/[^0-9]/', '', $p->damage()->or('0')->value());
        $accNum    = (float)preg_replace('/[^0-9.]/', '', $p->acc()->or('0')->value());
        $critNum   = (float)preg_replace('/[^0-9.]/', '', $p->critAcc()->or('0')->value());
        $winNum    = (float)preg_replace('/[^0-9.]/', '', $p->win()->or('0')->value());
        $weapon    = $p->weapon()->or('AK-47')->value();

        // Parse MM:SS into seconds
        $avgLifeRaw = trim($p->avgLife()->or('00:00')->value());
        $lifeSecs = 0;
        if (preg_match('/^(\d+):(\d+)$/', $avgLifeRaw, $m)) {
          $lifeSecs = ((int)$m[1] * 60) + (int)$m[2];
        }

        if (!isset($grouped[$key])) {
          $grouped[$key] = [
            'name'        => $displayName,
            'count'       => 0,
            'kill'        => 0.0,
            'death'       => 0.0,
            'score'       => 0.0,
            'meleKill'    => 0.0,
            'lifeSecs'    => 0.0,
            'streak'      => 0.0,
            'damage'      => 0.0,
            'acc'         => 0.0,
            'critAcc'     => 0.0,
            'win'         => 0.0,
            'weapon'      => $weapon,
          ];
        }

        $grouped[$key]['count']++;
        $grouped[$key]['kill']     += $killNum;
        $grouped[$key]['death']    += $deathNum;
        $grouped[$key]['score']    += $scoreNum;
        $grouped[$key]['meleKill'] += $meleNum;
        $grouped[$key]['lifeSecs'] += $lifeSecs;
        $grouped[$key]['streak']   += $streakNum;
        $grouped[$key]['damage']   += $dmgNum;
        $grouped[$key]['acc']      += $accNum;
        $grouped[$key]['critAcc']  += $critNum;
        $grouped[$key]['win']      += $winNum;
        $grouped[$key]['weapon']    = $weapon;
      }
    }

    $items = [];
    foreach ($grouped as $g) {
      $c = max(1, $g['count']);

      $avgKill   = $g['kill'] / $c;
      $avgDeath  = $g['death'] / $c;
      $kdVal     = $avgDeath > 0 ? ($avgKill / $avgDeath) : $avgKill;
      $avgScore  = $g['score'] / $c;
      $avgMele   = $g['meleKill'] / $c;
      $avgLife   = (int)round($g['lifeSecs'] / $c);
      $avgStreak = $g['streak'] / $c;
      $avgDmg    = $g['damage'] / $c;
      $avgAcc    = $g['acc'] / $c;
      $avgCrit   = $g['critAcc'] / $c;
      $avgWin    = $g['win'] / $c;

      $mins = str_pad((string)intdiv($avgLife, 60), 2, '0', STR_PAD_LEFT);
      $secs = str_pad((string)($avgLife % 60), 2, '0', STR_PAD_LEFT);

      $scoreFormatted = str_pad(number_format((int)round($avgScore), 0, '', '.'), 7, '0', STR_PAD_LEFT);
      $dmgFormatted   = str_pad(number_format((int)round($avgDmg), 0, '', '.'), 6, '0', STR_PAD_LEFT);

      $sortMap = [
        'kill'     => $avgKill,
        'death'    => $avgDeath,
        'kd'       => $kdVal,
        'score'    => $avgScore,
        'meleKill' => $avgMele,
        'avgLife'  => $avgLife,
        'streak'   => $avgStreak,
        'damage'   => $avgDmg,
        'acc'      => $avgAcc,
        'critAcc'  => $avgCrit,
        'win'      => $avgWin,
      ];

      $items[] = [
        'rank'        => '',
        'player'      => $g['name'],
        'kill'        => str_pad((string)(int)round($avgKill), 2, '0', STR_PAD_LEFT),
        'death'       => str_pad((string)(int)round($avgDeath), 2, '0', STR_PAD_LEFT),
        'kd'          => number_format($kdVal, 2, '.', ''),
        'bestScore'   => $scoreFormatted,
        'meleKill'    => str_pad((string)(int)round($avgMele), 2, '0', STR_PAD_LEFT),
        'avgLife'     => $mins . ':' . $secs,
        'streak'      => str_pad((string)(int)round($avgStreak), 2, '0', STR_PAD_LEFT),
        'damage'      => $dmgFormatted,
        'acc'         => str_pad((string)(int)round($avgAcc), 2, '0', STR_PAD_LEFT) . '%',
        'critAcc'     => str_pad((string)(int)round($avgCrit), 2, '0', STR_PAD_LEFT) . '%',
        'weapon'      => $g['weapon'],
        'win'         => (string)(int)round($avgWin),
        'tournaments' => (string)$c,
        '_primary'    => $sortMap[$sortBy] ?? $kdVal,
        '_tiebreak'   => $avgScore,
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

  /**
   * Virtual read-only children so the Kirby Panel displays the auto-averaged
   * General Leaderboard live inside Collezioni with zero manual work.
   */
  public function children(): Pages
  {
    if ($this->children instanceof Pages) {
      return $this->children;
    }

    $rows = $this->aggregatePlayers('kd');
    $pages = [];
    foreach ($rows as $idx => $row) {
      $slug = Str::slug($row['player']) ?: ('player-' . ($idx + 1));
      $pages[] = [
        'slug'     => $slug,
        'num'      => $idx + 1,
        'template' => 'giocatore-generale',
        'model'    => 'giocatore-generale',
        'content'  => [
          'title'       => $row['player'],
          'kill'        => $row['kill'],
          'death'       => $row['death'],
          'kd'          => $row['kd'],
          'bestScore'   => $row['bestScore'],
          'meleKill'    => $row['meleKill'],
          'avgLife'     => $row['avgLife'],
          'streak'      => $row['streak'],
          'damage'      => $row['damage'],
          'acc'         => $row['acc'],
          'critAcc'     => $row['critAcc'],
          'weapon'      => $row['weapon'],
          'win'         => $row['win'],
          'tournaments' => $row['tournaments'],
        ],
      ];
    }

    return $this->children = Pages::factory($pages, $this);
  }
}
