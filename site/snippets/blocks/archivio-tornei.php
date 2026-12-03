<?php
$torneiParent = $site->find('tornei');
$detailPage = $site->find('deathmatch-passato');
$detailBaseUrl = $detailPage ? $detailPage->url() : '';

$tiles = [];

// Automatically read all tournaments from Collezioni → Tornei
if ($torneiParent && $torneiParent->children()->isNotEmpty()) {
  foreach ($torneiParent->children() as $torneo) {
    $href = $detailBaseUrl
      ? $detailBaseUrl . '?torneo=' . rawurlencode($torneo->slug())
      : null;
    $tiles[] = [
      'month' => strtoupper($torneo->month()->or('MTH')->value()),
      'year'  => $torneo->year()->or('0000')->value(),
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
