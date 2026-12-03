<?php

use Kirby\Cms\Page;

class TorneoPage extends Page
{
  /**
   * Returns leaderboard rows automatically from an uploaded CSV file
   * (computing K/D and sorting by Score/Kill automatically), or falls back
   * to the manual standings structure field if no CSV is uploaded.
   */
  public function leaderboardRows(): array
  {
    $csvFile = $this->csvFile()->toFile() ?? $this->files()->filterBy('extension', 'csv')->first();

    if ($csvFile && is_readable($csvFile->root())) {
      $parsed = $this->parseCsvLeaderboard($csvFile->root());
      if (!empty($parsed)) {
        return $parsed;
      }
    }

    $rows = $this->standings()->toStructure();
    $items = [];
    $i = 1;
    foreach ($rows as $row) {
      $items[] = [
        'rank'      => $row->rank()->or((string)$i)->value(),
        'player'    => $row->player()->or('nome player')->value(),
        'kill'      => $row->kill()->or('00')->value(),
        'death'     => $row->death()->or('00')->value(),
        'kd'        => $row->kd()->or('0.00')->value(),
        'bestScore' => $row->bestScore()->or('000.000')->value(),
        'meleKill'  => $row->meleKill()->or('00')->value(),
        'avgLife'   => $row->avgLife()->or('00:00')->value(),
        'streak'    => $row->streak()->or('00')->value(),
        'damage'    => $row->damage()->or('00.000')->value(),
        'acc'       => $row->acc()->or('00%')->value(),
        'critAcc'   => $row->critAcc()->or('00%')->value(),
        'weapon'    => $row->weapon()->or('AK-47')->value(),
        'win'       => $row->win()->or('0')->value(),
      ];
      $i++;
    }

    return $items;
  }

  protected function parseCsvLeaderboard(string $path): array
  {
    $raw = file_get_contents($path);
    if ($raw === false || trim($raw) === '') {
      return [];
    }

    // Strip UTF-8 BOM if present
    $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
    $lines = preg_split('/\r\n|\r|\n/', trim($raw));
    if (count($lines) < 2) {
      return [];
    }

    // Auto-detect delimiter (, or ;)
    $headerLine = $lines[0];
    $delimiter = substr_count($headerLine, ';') > substr_count($headerLine, ',') ? ';' : ',';
    $headers = array_map(
      fn($h) => strtolower(preg_replace('/[^a-z0-9]/i', '', trim($h))),
      str_getcsv($headerLine, $delimiter)
    );

    $items = [];
    for ($l = 1; $l < count($lines); $l++) {
      if (trim($lines[$l]) === '') {
        continue;
      }
      $cols = str_getcsv($lines[$l], $delimiter);
      $map = [];
      foreach ($headers as $idx => $key) {
        $map[$key] = isset($cols[$idx]) ? trim($cols[$idx]) : '';
      }

      $killStr  = $map['kill'] ?? $map['kills'] ?? '00';
      $deathStr = $map['death'] ?? $map['deaths'] ?? '00';
      $killNum  = (float)preg_replace('/[^0-9.]/', '', $killStr);
      $deathNum = (float)preg_replace('/[^0-9.]/', '', $deathStr);

      $kdRaw = $map['kd'] ?? '';
      if ($kdRaw === '' || strtolower($kdRaw) === 'auto') {
        $kdVal = $deathNum > 0 ? $killNum / $deathNum : $killNum;
        $kdStr = number_format($kdVal, 2, '.', '');
      } else {
        $kdStr = $kdRaw;
      }

      $scoreStr = $map['score'] ?? $map['bestscore'] ?? '000.000';
      $scoreNum = (float)preg_replace('/[^0-9]/', '', $scoreStr);

      $items[] = [
        'rank'      => $map['rank'] ?? '',
        'player'    => $map['player'] ?? $map['nome'] ?? 'nome player',
        'kill'      => $killStr,
        'death'     => $deathStr,
        'kd'        => $kdStr,
        'bestScore' => $scoreStr,
        'meleKill'  => $map['melekill'] ?? $map['meleekill'] ?? '00',
        'avgLife'   => $map['avglife'] ?? '00:00',
        'streak'    => $map['streak'] ?? '00',
        'damage'    => $map['damage'] ?? '00.000',
        'acc'       => $map['acc'] ?? '00%',
        'critAcc'   => $map['critacc'] ?? '00%',
        'weapon'    => $map['weapon'] ?? 'AK-47',
        'win'       => $map['win'] ?? '0',
        '_scoreNum' => $scoreNum,
        '_killNum'  => $killNum,
      ];
    }

    // Sort automatically by Score (desc), then Kill (desc), unless explicit ranks were given
    $hasExplicitRanks = !empty($items) && $items[0]['rank'] !== '';
    if (!$hasExplicitRanks) {
      usort($items, function ($a, $b) {
        if ($b['_scoreNum'] !== $a['_scoreNum']) {
          return $b['_scoreNum'] <=> $a['_scoreNum'];
        }
        return $b['_killNum'] <=> $a['_killNum'];
      });
    }

    foreach ($items as $idx => &$item) {
      if ($item['rank'] === '') {
        $item['rank'] = (string)($idx + 1);
      }
      unset($item['_scoreNum'], $item['_killNum']);
    }

    return $items;
  }
}
