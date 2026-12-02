<?php
$image = $block->image()->toFile();
$title = $block->title();
$date = $block->date();
$titleColor = $block->titleColor()->or('white')->value();
?>
<div class="nm-hero nm-hero--title-<?= esc($titleColor, 'attr') ?><?= $image ? ' nm-hero--has-image' : '' ?>">
  <?php if ($image): ?>
    <img class="nm-hero__image" src="<?= $image->url() ?>" alt="<?= $image->alt()->or($title)->esc() ?>">
  <?php endif ?>

  <div class="nm-hero__titles">
    <?php if ($title->isNotEmpty()): ?>
      <h1 class="nm-hero__title"><span class="nm-hero__title-text"><?= $title->esc() ?></span></h1>
    <?php endif ?>

    <?php if ($date->isNotEmpty()): ?>
      <div class="nm-hero__date"><?= $date->esc() ?></div>
    <?php endif ?>
  </div>
</div>
