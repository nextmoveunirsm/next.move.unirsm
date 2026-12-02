<?php
$subtitle = $block->subtitle()->or('TABELLA MATCH');
$items = $block->items()->toStructure();

$cards = [];
if ($items->isNotEmpty()) {
  foreach ($items as $item) {
    $cards[] = [
      'date'    => $item->date()->or('17/12')->value(),
      'heading' => $item->heading()->value(),
      'text'    => $item->text()->value(),
      'image'   => $item->image()->toFile(),
    ];
  }
} else {
  for ($i = 0; $i < 4; $i++) {
    $cards[] = [
      'date'    => '17/12',
      'heading' => '',
      'text'    => '',
      'image'   => null,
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
            <img class="nm-match-grid__img" src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['heading'] ?: $card['date'])->esc() ?>">
          <?php endif ?>

          <?php if (!empty($card['heading']) || !empty($card['text'])): ?>
            <div class="nm-match-grid__box-content">
              <?php if (!empty($card['heading'])): ?>
                <h4 class="nm-match-grid__heading"><?= esc($card['heading']) ?></h4>
              <?php endif ?>
              <?php if (!empty($card['text'])): ?>
                <p class="nm-match-grid__text"><?= esc($card['text']) ?></p>
              <?php endif ?>
            </div>
          <?php endif ?>
        </div>
      </div>
    <?php endforeach ?>
  </div>
</div>
