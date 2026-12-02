<?php
$items = $block->items()->toStructure();

$tiles = [];
if ($items->isNotEmpty()) {
  foreach ($items as $item) {
    $tiles[] = [
      'month' => $item->month()->or('MTH')->value(),
      'year'  => $item->year()->or('0000')->value(),
      'url'   => $item->link()->toUrl(),
    ];
  }
} else {
  for ($i = 0; $i < 12; $i++) {
    $tiles[] = [
      'month' => $i === 0 ? 'FEB' : 'MTH',
      'year'  => $i === 0 ? '2027' : '0000',
      'url'   => null,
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
