<?php
$bg = $block->background()->or('purple-light')->value();
$items = $block->items()->toStructure();

$cards = [];
if ($items->isNotEmpty()) {
  foreach ($items as $item) {
    $cards[] = [
      'title' => $item->title()->or('TITOLO SEGNAPOSTO'),
      'text'  => $item->text(),
    ];
  }
} else {
  for ($i = 1; $i <= 4; $i++) {
    $cards[] = [
      'title' => new \Kirby\Content\Field(null, 'title', 'TITOLO SEGNAPOSTO 0' . $i),
      'text'  => new \Kirby\Content\Field(null, 'text', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do **eiusmod tempor** incididunt ut labore et dolore magna aliqua.'),
    ];
  }
}
?>
<div class="nm-griglia-testi nm-griglia-testi--<?= esc($bg, 'attr') ?>">
  <div class="nm-griglia-testi__grid">
    <?php foreach ($cards as $card): ?>
      <article class="nm-griglia-testi__item">
        <h2 class="nm-griglia-testi__title"><?= $card['title']->esc() ?></h2>
        <?php if ($card['text']->isNotEmpty()): ?>
          <div class="nm-griglia-testi__body">
            <?= $card['text']->kt() ?>
          </div>
        <?php endif ?>
      </article>
    <?php endforeach ?>
  </div>
</div>
