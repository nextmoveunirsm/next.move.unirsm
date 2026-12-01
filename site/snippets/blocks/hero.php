<?php
$image = $block->image()->toFile();
$title = $block->title();
?>
<div class="nm-hero<?= $image ? ' nm-hero--has-image' : '' ?>">
  <?php if ($image): ?>
    <img class="nm-hero__image" src="<?= $image->url() ?>" alt="<?= $image->alt()->or($title)->esc() ?>">
  <?php endif ?>

  <?php if ($title->isNotEmpty()): ?>
    <h1 class="nm-hero__title"><?= $title->esc() ?></h1>
  <?php endif ?>
</div>
