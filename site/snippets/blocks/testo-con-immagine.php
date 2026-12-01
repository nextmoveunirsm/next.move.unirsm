<?php
$text = $block->text();
$image = $block->image()->toFile();
?>
<div class="nm-text-image">
  <div class="nm-text-image__text">
    <?= $text->kt() ?>
  </div>
  <div class="nm-text-image__media">
    <?php if ($image): ?>
      <img src="<?= $image->url() ?>" alt="<?= $image->alt()->esc() ?>">
    <?php endif ?>
  </div>
</div>
