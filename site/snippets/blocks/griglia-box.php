<?php
$subtitle = $block->subtitle()->or('RICONOSCIMENTI');
$source = $block->source()->or('collection')->value();

$cards = [];

if ($source === 'collection') {
  $ricParent = $site->find('riconoscimenti');
  if ($ricParent && $ricParent->children()->isNotEmpty()) {
    foreach ($ricParent->children() as $award) {
      $nickname = method_exists($award, 'winnerNickname')
        ? $award->winnerNickname()
        : strtoupper($award->title()->value());
      $label = method_exists($award, 'awardLabel')
        ? $award->awardLabel()
        : $award->caption()->or($award->title())->value();

      $cards[] = [
        'image'   => $award->content()->get('image')->toFile() ?? $award->image(),
        'title'   => $nickname,
        'caption' => $label,
      ];
    }
  }
}

if (empty($cards)) {
  $items = $block->items()->toStructure();
  if ($items->isNotEmpty()) {
    foreach ($items as $item) {
      $cards[] = [
        'image'   => $item->image()->toFile(),
        'title'   => $item->title()->or('BABA YAGA')->value(),
        'caption' => $item->caption()->or('Player con più kill')->value(),
      ];
    }
  } else {
    for ($i = 0; $i < 4; $i++) {
      $cards[] = [
        'image'   => null,
        'title'   => 'BABA YAGA',
        'caption' => 'Player con più kill',
      ];
    }
  }
}
?>
<div class="nm-box-grid">
  <h3 class="nm-subtitle nm-box-grid__subtitle"><?= $subtitle->esc() ?></h3>

  <div class="nm-box-grid__cols">
    <?php foreach ($cards as $card): ?>
      <article class="nm-box-grid__box">
        <div class="nm-box-grid__media">
          <?php if ($card['image']): ?>
            <img src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['title'])->esc() ?>">
          <?php endif ?>
        </div>

        <div class="nm-box-grid__meta">
          <?php if (!empty($card['title'])): ?>
            <h4 class="nm-box-grid__title"><?= esc($card['title']) ?></h4>
          <?php endif ?>
          <?php if (!empty($card['caption'])): ?>
            <p class="nm-box-grid__caption"><?= esc($card['caption']) ?></p>
          <?php endif ?>
        </div>
      </article>
    <?php endforeach ?>
  </div>
</div>
