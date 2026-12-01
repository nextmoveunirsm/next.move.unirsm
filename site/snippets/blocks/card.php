<?php
$image = $block->image()->toFile();
$style = $block->style()->or('white')->value();
$url = $block->link()->toUrl();
?>
<article class="nm-card nm-card--<?= esc($style, 'attr') ?>">
  <?php if ($image): ?>
    <div class="nm-card__media">
      <img src="<?= $image->url() ?>" alt="<?= $image->alt()->or($block->title())->esc() ?>">
    </div>
  <?php endif ?>

  <div class="nm-card__body">
    <?php if ($block->badge()->isNotEmpty()): ?>
      <span class="nm-card__badge"><?= $block->badge()->esc() ?></span>
    <?php endif ?>

    <?php if ($block->title()->isNotEmpty()): ?>
      <h2 class="nm-card__title"><?= $block->title()->esc() ?></h2>
    <?php endif ?>

    <?php if ($block->subtitle()->isNotEmpty()): ?>
      <h3 class="nm-card__subtitle"><?= $block->subtitle()->esc() ?></h3>
    <?php endif ?>

    <?php if ($block->text()->isNotEmpty()): ?>
      <div class="nm-card__text"><?= $block->text() ?></div>
    <?php endif ?>

    <?php if ($url): ?>
      <a class="nm-card__link" href="<?= esc($url, 'attr') ?>">
        <?= $block->linkLabel()->or('Scopri di più')->esc() ?> →
      </a>
    <?php endif ?>
  </div>
</article>
