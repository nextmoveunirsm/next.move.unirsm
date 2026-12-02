<?php
$subtitle = $block->subtitle()->or('TABELLA MATCH');
$items = $block->items()->toStructure();

$cards = [];
if ($items->isNotEmpty()) {
  foreach ($items as $item) {
    $cards[] = [
      'date'  => $item->date()->or('02/12/2026')->value(),
      'image' => $item->image()->toFile(),
    ];
  }
} else {
  for ($i = 0; $i < 4; $i++) {
    $cards[] = [
      'date'  => '02/12/2026',
      'image' => null,
    ];
  }
}
?>
<div class="nm-match-grid">
  <h3 class="nm-subtitle nm-match-grid__subtitle"><?= $subtitle->esc() ?></h3>

  <div class="nm-match-grid__cols">
    <?php foreach ($cards as $card): ?>
      <div class="nm-match-grid__item">
        <div class="nm-match-grid__date"><?= esc($card['date']) ?></div>
        <div class="nm-match-grid__box">
          <?php if ($card['image']): ?>
            <img src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['date'])->esc() ?>">
          <?php endif ?>
        </div>
      </div>
    <?php endforeach ?>
  </div>
</div>
