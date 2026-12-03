<?php
$heading   = $block->heading()->or('ABOUT');
$col1Title = $block->col1Title()->or('Telefono');
$col1Text  = $block->col1Text()->or('+378 0549 883 633');
$col2Title = $block->col2Title()->or('E-mail');
$col2Text  = $block->col2Text()->or('next.move.unirsm@gmail.com');
$col3Title = $block->col3Title()->or('Social');
$col3Text  = $block->col3Text();
$col4Title = $block->col4Title()->or('Posizione');
$col4Text  = $block->col4Text();
$image     = $block->image()->toFile();
?>
<div class="nm-about-contatti">
  <h1 class="nm-about-contatti__heading"><?= $heading->esc() ?></h1>

  <div class="nm-about-contatti__grid">
    <div class="nm-about-contatti__cell nm-about-contatti__cell--r1c1">
      <h2 class="nm-about-contatti__title"><?= $col1Title->esc() ?></h2>
      <div class="nm-about-contatti__text"><?= nl2br($col1Text->esc()) ?></div>
    </div>

    <div class="nm-about-contatti__cell nm-about-contatti__cell--r1c2">
      <h2 class="nm-about-contatti__title"><?= $col2Title->esc() ?></h2>
      <div class="nm-about-contatti__text"><?= nl2br($col2Text->esc()) ?></div>
    </div>

    <div class="nm-about-contatti__media">
      <?php if ($image): ?>
        <img src="<?= $image->url() ?>" alt="<?= $image->alt()->or($heading)->esc() ?>">
      <?php endif ?>
    </div>

    <div class="nm-about-contatti__cell nm-about-contatti__cell--r2c1">
      <h2 class="nm-about-contatti__title"><?= $col3Title->esc() ?></h2>
      <div class="nm-about-contatti__text"><?= nl2br($col3Text->esc()) ?></div>
    </div>

    <div class="nm-about-contatti__cell nm-about-contatti__cell--r2c2">
      <h2 class="nm-about-contatti__title"><?= $col4Title->esc() ?></h2>
      <div class="nm-about-contatti__text"><?= nl2br($col4Text->esc()) ?></div>
    </div>
  </div>
</div>
