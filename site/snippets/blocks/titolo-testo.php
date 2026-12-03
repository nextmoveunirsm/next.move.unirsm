<?php
$heading = $block->heading();
$text = $block->text();
?>
<div class="nm-title-text">
  <div class="nm-title-text__grid">
    <div class="nm-title-text__left">
      <?php if ($heading->isNotEmpty()): ?>
        <h3 class="nm-title-text__heading"><?= $heading->esc() ?></h3>
      <?php endif ?>
    </div>
    <div class="nm-title-text__right">
      <?php if ($text->isNotEmpty()): ?>
        <div class="nm-title-text__body"><?= $text->kt() ?></div>
      <?php endif ?>
    </div>
  </div>
</div>
