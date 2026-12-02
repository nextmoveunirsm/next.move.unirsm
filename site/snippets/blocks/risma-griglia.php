<?php
$image1 = $block->image1()->toFile();
$image2 = $block->image2()->toFile();
?>
<div class="nm-risma-grid">
  <div class="nm-risma-grid__layout">
    <!-- Row 1: Col 1 text, Col 2 text, Col 3-4 merged image -->
    <div class="nm-risma-grid__text-col">
      <?php if ($block->col1Heading()->isNotEmpty()): ?>
        <h4 class="nm-four-cols__heading"><?= nl2br($block->col1Heading()->esc()) ?></h4>
      <?php endif ?>
      <?php if ($block->col1Text()->isNotEmpty()): ?>
        <div class="nm-four-cols__text"><?= $block->col1Text()->kt() ?></div>
      <?php endif ?>
    </div>

    <div class="nm-risma-grid__text-col">
      <?php if ($block->col2Heading()->isNotEmpty()): ?>
        <h4 class="nm-four-cols__heading"><?= nl2br($block->col2Heading()->esc()) ?></h4>
      <?php endif ?>
      <?php if ($block->col2Text()->isNotEmpty()): ?>
        <div class="nm-four-cols__text"><?= $block->col2Text()->kt() ?></div>
      <?php endif ?>
    </div>

    <div class="nm-risma-grid__media">
      <?php if ($image1): ?>
        <img src="<?= $image1->url() ?>" alt="<?= $image1->alt()->esc() ?>">
      <?php endif ?>
    </div>

    <!-- Row 2: Col 1-2 merged image, Col 3 text, Col 4 text -->
    <div class="nm-risma-grid__media">
      <?php if ($image2): ?>
        <img src="<?= $image2->url() ?>" alt="<?= $image2->alt()->esc() ?>">
      <?php endif ?>
    </div>

    <div class="nm-risma-grid__text-col">
      <?php if ($block->col3Heading()->isNotEmpty()): ?>
        <h4 class="nm-four-cols__heading"><?= nl2br($block->col3Heading()->esc()) ?></h4>
      <?php endif ?>
      <?php if ($block->col3Text()->isNotEmpty()): ?>
        <div class="nm-four-cols__text"><?= $block->col3Text()->kt() ?></div>
      <?php endif ?>
    </div>

    <div class="nm-risma-grid__text-col">
      <?php if ($block->col4Heading()->isNotEmpty()): ?>
        <h4 class="nm-four-cols__heading"><?= nl2br($block->col4Heading()->esc()) ?></h4>
      <?php endif ?>
      <?php if ($block->col4Text()->isNotEmpty()): ?>
        <div class="nm-four-cols__text"><?= $block->col4Text()->kt() ?></div>
      <?php endif ?>
    </div>
  </div>
</div>
