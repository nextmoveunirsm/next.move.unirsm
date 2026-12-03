<?php
$heading = $block->heading()->or('Bookshop');
$headingColor = $block->headingColor()->or('black')->value();
$bg = $block->background()->or('green-light')->value();
$ctaLabel = $block->ctaLabel();
$ctaUrl = $block->ctaLink()->toUrl();
$items = $block->items()->toStructure();

$cards = [];
if ($items->isNotEmpty()) {
  foreach ($items as $item) {
    $cards[] = [
      'image'     => $item->image()->toFile(),
      'author'    => $item->author()->or('Autore')->value(),
      'bookTitle' => $item->bookTitle()->or('Titolo del libro')->value(),
      'price'     => $item->price()->or('€ 20,00')->value(),
      'url'       => $item->link()->toUrl(),
    ];
  }
} else {
  for ($i = 0; $i < 6; $i++) {
    $cards[] = [
      'image'     => null,
      'author'    => 'Autore',
      'bookTitle' => 'Titolo del libro',
      'price'     => '€ 20,00',
      'url'       => null,
    ];
  }
}
?>
<div class="nm-bookshop nm-vetrina--<?= esc($bg, 'attr') ?>">
  <div class="nm-vetrina__header">
    <h3 class="nm-vetrina__heading<?= $headingColor === 'purple' ? ' nm-vetrina__heading--purple' : '' ?>"><?= $heading->esc() ?></h3>

    <?php if ($ctaLabel->isNotEmpty()): ?>
      <?php if ($ctaUrl): ?>
        <a class="nm-scopri-btn" href="<?= esc($ctaUrl, 'attr') ?>">
          <span class="nm-scopri-btn__label"><?= $ctaLabel->esc() ?></span>
          <span class="nm-scopri-btn__arrow" aria-hidden="true">→</span>
        </a>
      <?php else: ?>
        <span class="nm-scopri-btn">
          <span class="nm-scopri-btn__label"><?= $ctaLabel->esc() ?></span>
          <span class="nm-scopri-btn__arrow" aria-hidden="true">→</span>
        </span>
      <?php endif ?>
    <?php endif ?>
  </div>

  <div class="nm-bookshop__grid">
    <?php foreach ($cards as $card): ?>
      <?php $tag = $card['url'] ? 'a' : 'article'; ?>
      <<?= $tag ?> class="nm-bookshop__card" <?= $card['url'] ? 'href="' . esc($card['url'], 'attr') . '"' : '' ?>>
        <div class="nm-bookshop__frame">
          <div class="nm-bookshop__cover">
            <?php if ($card['image']): ?>
              <img src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['bookTitle'])->esc() ?>">
            <?php endif ?>
          </div>
        </div>

        <div class="nm-vetrina__info">
          <div class="nm-vetrina__title"><?= esc($card['author']) ?></div>
          <?php if (!empty($card['bookTitle'])): ?>
            <div class="nm-vetrina__detail"><?= esc($card['bookTitle']) ?></div>
          <?php endif ?>
          <?php if (!empty($card['price'])): ?>
            <div class="nm-vetrina__date"><?= esc($card['price']) ?></div>
          <?php endif ?>
        </div>
      </<?= $tag ?>>
    <?php endforeach ?>
  </div>
</div>
