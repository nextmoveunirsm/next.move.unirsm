<?php
$col1Title = $block->col1Title()->or('Il progetto');
$col1Text  = $block->col1Text();
$col2Title = $block->col2Title()->or('Il nostro obiettivo');
$col2Text  = $block->col2Text();
$col3Title = $block->col3Title()->or('Selezioni');
$col3Text  = $block->col3Text();
$col4Title = $block->col4Title()->or('Deathmatch');
$col4Text  = $block->col4Text();
?>
<div class="nm-about-nextmove">
  <div class="nm-about-nextmove__grid">
    <div class="nm-about-nextmove__logo nm-about-nextmove__logo--next">
      <img src="<?= url('assets/images/logo-next.svg') ?>" alt="NEXT">
    </div>

    <div class="nm-about-nextmove__cell">
      <h2 class="nm-about-contatti__title"><?= $col1Title->esc() ?></h2>
      <?php if ($col1Text->isNotEmpty()): ?>
        <div class="nm-about-nextmove__body"><?= $col1Text->kt() ?></div>
      <?php endif ?>
    </div>

    <div class="nm-about-nextmove__cell">
      <h2 class="nm-about-contatti__title"><?= $col2Title->esc() ?></h2>
      <?php if ($col2Text->isNotEmpty()): ?>
        <div class="nm-about-nextmove__body"><?= $col2Text->kt() ?></div>
      <?php endif ?>
    </div>

    <div class="nm-about-nextmove__cell">
      <h2 class="nm-about-contatti__title"><?= $col3Title->esc() ?></h2>
      <?php if ($col3Text->isNotEmpty()): ?>
        <div class="nm-about-nextmove__body"><?= $col3Text->kt() ?></div>
      <?php endif ?>
    </div>

    <div class="nm-about-nextmove__cell">
      <h2 class="nm-about-contatti__title"><?= $col4Title->esc() ?></h2>
      <?php if ($col4Text->isNotEmpty()): ?>
        <div class="nm-about-nextmove__body"><?= $col4Text->kt() ?></div>
      <?php endif ?>
    </div>

    <div class="nm-about-nextmove__logo nm-about-nextmove__logo--move">
      <img src="<?= url('assets/images/logo-move.svg') ?>" alt="MOVE">
    </div>
  </div>
</div>
