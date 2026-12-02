<?php
$heading = $block->heading()->or('EVENTI');
$bg = $block->background()->or('purple-light')->value();
$items = $block->items()->toStructure();

$cards = [];
if ($items->isNotEmpty()) {
  foreach ($items as $item) {
    $cards[] = [
      'image'  => $item->image()->toFile(),
      'title'  => $item->title()->or('Titolo evento')->value(),
      'detail' => $item->detail()->or('Tipologia / Ospite')->value(),
      'date'   => $item->date()->or('03/01/2027')->value(),
      'url'    => $item->link()->toUrl(),
    ];
  }
} else {
  for ($i = 0; $i < 4; $i++) {
    $cards[] = [
      'image'  => null,
      'title'  => 'Titolo evento',
      'detail' => 'Tipologia / Ospite',
      'date'   => '03/01/2027',
      'url'    => null,
    ];
  }
}
?>
<div class="nm-vetrina nm-vetrina--<?= esc($bg, 'attr') ?>">
  <h3 class="nm-vetrina__heading"><?= $heading->esc() ?></h3>

  <div class="nm-vetrina__grid">
    <?php foreach ($cards as $card): ?>
      <?php $tag = $card['url'] ? 'a' : 'article'; ?>
      <<?= $tag ?> class="nm-vetrina__card" <?= $card['url'] ? 'href="' . esc($card['url'], 'attr') . '"' : '' ?>>
        <div class="nm-vetrina__poster">
          <?php if ($card['image']): ?>
            <img src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['title'])->esc() ?>">
          <?php endif ?>
        </div>

        <div class="nm-vetrina__info">
          <div class="nm-vetrina__title"><?= esc($card['title']) ?></div>
          <?php if (!empty($card['detail'])): ?>
            <div class="nm-vetrina__detail"><?= esc($card['detail']) ?></div>
          <?php endif ?>
          <?php if (!empty($card['date'])): ?>
            <div class="nm-vetrina__date"><?= esc($card['date']) ?></div>
          <?php endif ?>
        </div>
      </<?= $tag ?>>
    <?php endforeach ?>
  </div>
</div>
