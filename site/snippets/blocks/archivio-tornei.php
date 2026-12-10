<?php
$torneiParent = $site->find('tornei');
$detailPage = $site->find('deathmatch-passato');
$detailBaseUrl = $detailPage ? $detailPage->url() : '';

$monthNames = [
  1 => 'GEN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR',
  5 => 'MAG', 6 => 'GIU', 7 => 'LUG', 8 => 'AGO',
  9 => 'SET', 10 => 'OTT', 11 => 'NOV', 12 => 'DIC',
];

$autoTornei = $block->autoTornei()->isNotEmpty() ? $block->autoTornei()->toBool() : true;
$excludedSlugs = array_filter(array_map('trim', $block->excludedTornei()->split(',')));

$resolveTorneo = static function ($torneo) use ($monthNames, $detailBaseUrl): array {
  $month = strtoupper((string)$torneo->month()->value());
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

  return [
    'month' => $month ?: 'MTH',
    'year'  => $year ?: '0000',
    'url'   => $href,
    'slug'  => $torneo->slug(),
  ];
};

$tiles = [];
$includedSlugs = [];

// 1. Render explicit squares from the block's structure (exact order chosen by user)
foreach ($block->items()->toStructure() as $item) {
  $linkedTorneo = $item->torneo()->toPage();
  if ($linkedTorneo) {
    $resolved = $resolveTorneo($linkedTorneo);
    $includedSlugs[] = $resolved['slug'];
    $customUrl = $item->link()->isNotEmpty() ? $item->link()->toUrl() : null;
    $tiles[] = [
      'month' => $resolved['month'],
      'year'  => $resolved['year'],
      'url'   => $customUrl ?: $resolved['url'],
    ];
  } else {
    $tiles[] = [
      'month' => strtoupper((string)$item->month()->or('MTH')->value()),
      'year'  => (string)$item->year()->or('0000')->value(),
      'url'   => $item->link()->isNotEmpty() ? $item->link()->toUrl() : null,
    ];
  }
}

// 2. Automatically append any NEW tournament from Collezioni → Tornei not already present or excluded
if ($autoTornei && $torneiParent && $torneiParent->children()->isNotEmpty()) {
  foreach ($torneiParent->children() as $torneo) {
    $slug = $torneo->slug();
    if (in_array($slug, $includedSlugs, true) || in_array($slug, $excludedSlugs, true)) {
      continue;
    }
    $resolved = $resolveTorneo($torneo);
    $tiles[] = [
      'month' => $resolved['month'],
      'year'  => $resolved['year'],
      'url'   => $resolved['url'],
    ];
  }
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
