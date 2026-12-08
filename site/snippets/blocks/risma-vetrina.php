<?php
$heading = $block->heading();
$bg = $block->background()->or('purple-light')->value();
$ctaLabel = $block->ctaLabel();
$ctaUrl = $block->ctaLink()->toUrl();
$source = $block->source()->or('collection')->value();
$categoryFilter = strtoupper(trim((string)$block->categoryFilter()->value()));
$limit = $block->limit()->isNotEmpty() ? $block->limit()->toInt() : 4;

$cards = [];

if ($source === 'collection') {
  $parent = $site->find('eventi');
  if ($parent) {
    $pages = $parent->children()->listed()->flip();
    if ($categoryFilter !== '') {
      $pages = $pages->filter(fn($p) => strtoupper((string)$p->category()->value()) === $categoryFilter);
    }
    if ($limit > 0) {
      $pages = $pages->limit($limit);
    }
    foreach ($pages as $p) {
      $cards[] = [
        'image'  => $p->content()->get('cover')->toFile() ?? $p->image(),
        'title'  => $p->title()->value(),
        'detail' => $p->detail()->value(),
        'date'   => $p->date()->value(),
        'url'    => $p->url(),
      ];
    }
  }
}

if (empty($cards)) {
  $items = $block->items()->toStructure();
  foreach ($items as $item) {
    $cards[] = [
      'image'  => $item->image()->toFile(),
      'title'  => $item->title()->or('Titolo evento')->value(),
      'detail' => $item->detail()->or('Tipologia / Ospite')->value(),
      'date'   => $item->date()->or('11/02/2027')->value(),
      'url'    => $item->link()->toUrl(),
    ];
  }
}
?>
<div class="nm-vetrina nm-vetrina--<?= esc($bg, 'attr') ?>">
  <?php if ($heading->isNotEmpty() || $ctaLabel->isNotEmpty()): ?>
    <div class="nm-vetrina__header">
      <?php if ($heading->isNotEmpty()): ?>
        <h3 class="nm-vetrina__heading"><?= $heading->esc() ?></h3>
      <?php endif ?>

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
  <?php endif ?>

  <div class="nm-vetrina__grid">
    <?php foreach ($cards as $index => $card): ?>
      <?php
      $tag = $card['url'] ? 'a' : 'article';
      $frameClass = ($index % 2 === 0) ? 'nm-vetrina__poster--purple' : 'nm-vetrina__poster--green';
      ?>
      <<?= $tag ?> class="nm-vetrina__card" <?= $card['url'] ? 'href="' . esc($card['url'], 'attr') . '"' : '' ?>>
        <div class="nm-vetrina__poster <?= $frameClass ?>">
          <div class="nm-vetrina__poster-inner">
            <?php if ($card['image']): ?>
              <img src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['title'])->esc() ?>">
            <?php endif ?>
          </div>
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
