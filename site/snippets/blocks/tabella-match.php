<?php
$subtitle = $block->subtitle()->or('TABELLA MATCH');
$items = $block->items()->toStructure();

$cards = [];
if ($items->isNotEmpty()) {
  foreach ($items as $item) {
    $cards[] = [
      'date'    => $item->date()->or('17/12')->value(),
      'heading' => $item->heading()->value(),
      'text'    => $item->text(),
      'theme'   => $item->theme()->or('gray')->value(),
      'image'   => $item->image()->toFile(),
    ];
  }
} else {
  for ($i = 0; $i < 4; $i++) {
    $cards[] = [
      'date'    => '17/12',
      'heading' => '',
      'text'    => null,
      'theme'   => 'gray',
      'image'   => null,
    ];
  }
}
?>
<div class="nm-match-grid">
  <h3 class="nm-subtitle nm-match-grid__subtitle"><?= $subtitle->esc() ?></h3>

  <div class="nm-match-grid__cols">
    <?php foreach ($cards as $card): ?>
      <div class="nm-match-grid__item nm-match-grid__item--<?= esc($card['theme'], 'attr') ?>">
        <div class="nm-match-grid__date"><?= esc($card['date']) ?></div>
        <div class="nm-match-grid__box">
          <?php if ($card['image']): ?>
            <img class="nm-match-grid__img" src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['heading'] ?: $card['date'])->esc() ?>">
          <?php endif ?>

          <?php if (!empty($card['heading']) || ($card['text'] && $card['text']->isNotEmpty())): ?>
            <div class="nm-match-grid__box-content">
              <?php if (!empty($card['heading'])): ?>
                <h4 class="nm-match-grid__heading"><?= esc($card['heading']) ?></h4>
              <?php endif ?>
              <?php if ($card['text'] && $card['text']->isNotEmpty()): ?>
                <div class="nm-match-grid__text"><?= $card['text']->kt() ?></div>
              <?php endif ?>
            </div>
          <?php endif ?>
        </div>
      </div>
    <?php endforeach ?>
  </div>
</div>
