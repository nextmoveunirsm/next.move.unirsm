<?php
$heading = $block->heading()->or('Negozio');
$headingColor = $block->headingColor()->or('black')->value();
$bg = $block->background()->or('purple-light')->value();
$cols = $block->columns()->or('4')->value();
$ctaLabel = $block->ctaLabel();
$ctaUrl = $block->ctaLink()->toUrl();
$source = $block->source()->or('collection')->value();
$limit = $block->limit()->isNotEmpty() ? $block->limit()->toInt() : ($cols === '3' ? 3 : 4);

$cards = [];

if ($source === 'collection') {
  $parent = $site->find('oggetti');
  if ($parent) {
    $pages = $parent->children()->listed()->flip();
    if ($limit > 0) {
      $pages = $pages->limit($limit);
    }
    foreach ($pages as $p) {
      $cards[] = [
        'image'      => $p->content()->get('cover')->toFile() ?? $p->image(),
        'author'     => $p->author()->or('Autore')->value(),
        'objectName' => $p->title()->value(),
        'price'      => $p->price()->or('€ 25,00')->value(),
        'url'        => $p->url(),
      ];
    }
  }
}

if (empty($cards)) {
  $items = $block->items()->toStructure();
  foreach ($items as $item) {
    $cards[] = [
      'image'      => $item->image()->toFile(),
      'author'     => $item->author()->or('Autore')->value(),
      'objectName' => $item->objectName()->or('Nome oggetto')->value(),
      'price'      => $item->price()->or('€ 25,00')->value(),
      'url'        => $item->link()->toUrl(),
    ];
  }
}
?>
<div class="nm-negozio nm-vetrina--<?= esc($bg, 'attr') ?>">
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

  <div class="nm-negozio__grid<?= $cols === '3' ? ' nm-negozio__grid--3' : '' ?>">
    <?php foreach ($cards as $card): ?>
      <?php $tag = $card['url'] ? 'a' : 'article'; ?>
      <<?= $tag ?> class="nm-negozio__card" <?= $card['url'] ? 'href="' . esc($card['url'], 'attr') . '"' : '' ?>>
        <div class="nm-negozio__frame">
          <div class="nm-negozio__media">
            <?php if ($card['image']): ?>
              <img src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['objectName'])->esc() ?>">
            <?php endif ?>
          </div>
        </div>

        <div class="nm-vetrina__info">
          <div class="nm-vetrina__title"><?= esc($card['author']) ?></div>
          <?php if (!empty($card['objectName'])): ?>
            <div class="nm-vetrina__detail"><?= esc($card['objectName']) ?></div>
          <?php endif ?>
          <?php if (!empty($card['price'])): ?>
            <div class="nm-vetrina__date"><?= esc($card['price']) ?></div>
          <?php endif ?>
        </div>
      </<?= $tag ?>>
    <?php endforeach ?>
  </div>
</div>
