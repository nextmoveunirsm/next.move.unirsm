<?php
$heading = $block->heading()->or('Bookshop');
$headingColor = $block->headingColor()->or('black')->value();
$bg = $block->background()->or('green-light')->value();
$ctaLabel = $block->ctaLabel();
$ctaUrl = $block->ctaLink()->toUrl();
$source = $block->source()->or('collection')->value();
$limit = $block->limit()->isNotEmpty() ? $block->limit()->toInt() : 6;

$cards = [];

if ($source === 'collection') {
  $parent = $site->find('libri');
  if ($parent) {
    $pages = $parent->children()->listed()->flip();
    if ($limit > 0) {
      $pages = $pages->limit($limit);
    }
    foreach ($pages as $p) {
      $cards[] = [
        'image'     => $p->content()->get('cover')->toFile() ?? $p->image(),
        'author'    => $p->author()->or('Autore')->value(),
        'bookTitle' => $p->title()->value(),
        'price'     => $p->price()->or('€ 20,00')->value(),
        'url'       => $p->url(),
      ];
    }
  }
}

if (empty($cards)) {
  $items = $block->items()->toStructure();
  foreach ($items as $item) {
    $cards[] = [
      'image'     => $item->image()->toFile(),
      'author'    => $item->author()->or('Autore')->value(),
      'bookTitle' => $item->bookTitle()->or('Titolo del libro')->value(),
      'price'     => $item->price()->or('€ 20,00')->value(),
      'url'       => $item->link()->toUrl(),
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
