<?php
$torneiParent = $site->find('tornei');
$detailPage = $site->find('deathmatch-passato');
$detailBaseUrl = $detailPage ? $detailPage->url() : '';

$monthNames = [
  1 => 'GEN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR',
  5 => 'MAG', 6 => 'GIU', 7 => 'LUG', 8 => 'AGO',
  9 => 'SET', 10 => 'OTT', 11 => 'NOV', 12 => 'DIC',
];

$tiles = [];

// Automatically read all tournaments from Collezioni → Tornei
if ($torneiParent && $torneiParent->children()->isNotEmpty()) {
  foreach ($torneiParent->children() as $torneo) {
    $month = strtoupper($torneo->month()->value());
    $year  = trim((string)$torneo->year()->value());
    $rawDate = trim((string)$torneo->date()->value());

    if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $rawDate, $m)) {
      $mNum = (int)$m[2];
      $month = $monthNames[$mNum] ?? ($month ?: 'MTH');
      $year  = $m[3];
    }

    $href = $detailBaseUrl
      ? $detailBaseUrl . '?torneo=' . rawurlencode($torneo->slug())
      : null;

    $tiles[] = [
      'month' => $month ?: 'MTH',
      'year'  => $year ?: '0000',
      'url'   => $href,
    ];
  }
}

// Fill remaining slots up to 12 (6x2 grid) with placeholders
while (count($tiles) < 12) {
  $tiles[] = [
    'month' => 'MTH',
    'year'  => '0000',
    'url'   => null,
  ];
}
?>
<div class="nm-archive-grid">
  <div class="nm-archive-grid__cols">
    <?php foreach ($tiles as $tile): ?>
      <?php if ($tile['url']): ?>
        <a class="nm-archive-grid__tile" href="<?= esc($tile['url'], 'attr') ?>">
          <span class="nm-archive-grid__stack">
            <span class="nm-archive-grid__month"><?= esc($tile['month']) ?></span>
            <span class="nm-archive-grid__year"><?= esc($tile['year']) ?></span>
          </span>
        </a>
      <?php else: ?>
        <div class="nm-archive-grid__tile">
          <span class="nm-archive-grid__stack">
            <span class="nm-archive-grid__month"><?= esc($tile['month']) ?></span>
            <span class="nm-archive-grid__year"><?= esc($tile['year']) ?></span>
          </span>
        </div>
      <?php endif ?>
    <?php endforeach ?>
  </div>
</div>
