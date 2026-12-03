<?php
$heading = $block->heading();
$text = $block->text();
$variant = $block->variant()->or('default')->value();
$isHero = str_starts_with($variant, 'hero-');
$headingTag = $isHero ? 'h1' : 'h3';
?>
<div class="nm-title-text nm-title-text--<?= esc($variant, 'attr') ?>">
  <div class="nm-title-text__grid">
    <div class="nm-title-text__left">
      <?php if ($heading->isNotEmpty()): ?>
        <<?= $headingTag ?> class="nm-title-text__heading"><?= $heading->esc() ?></<?= $headingTag ?>>
      <?php endif ?>
    </div>
    <div class="nm-title-text__right">
      <?php if ($text->isNotEmpty()): ?>
        <div class="nm-title-text__body"><?= $text->kt() ?></div>
      <?php endif ?>
    </div>
  </div>
</div>
