<?php
$alt     = $block->alt();
$caption = $block->caption();
$link    = $block->link();
$src     = null;

if ($block->location() == 'web') {
  $src = $block->src()->esc();
} elseif ($image = $block->image()->toFile()) {
  $alt = $alt->or($image->alt());
  $src = $image->url();
}
?>
<figure class="nm-image-block">
  <div class="nm-image-box">
    <?php if ($src): ?>
      <?php if ($link->isNotEmpty()): ?>
        <a href="<?= esc($link->toUrl(), 'attr') ?>">
          <img src="<?= $src ?>" alt="<?= $alt->esc() ?>">
        </a>
      <?php else: ?>
        <img src="<?= $src ?>" alt="<?= $alt->esc() ?>">
      <?php endif ?>
    <?php endif ?>
  </div>
  <?php if ($caption->isNotEmpty()): ?>
    <figcaption><?= $caption ?></figcaption>
  <?php endif ?>
</figure>
