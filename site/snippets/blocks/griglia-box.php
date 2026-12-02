<?php
$subtitle = $block->subtitle()->or('STATISTICHE');
$items = $block->items()->toStructure();

$boxes = [];
if ($items->isNotEmpty()) {
  foreach ($items as $item) {
    $boxes[] = $item->image()->toFile();
  }
} else {
  $boxes = [null, null, null, null];
}
?>
<div class="nm-box-grid">
  <h3 class="nm-subtitle nm-box-grid__subtitle"><?= $subtitle->esc() ?></h3>

  <div class="nm-box-grid__cols">
    <?php foreach ($boxes as $image): ?>
      <div class="nm-box-grid__box">
        <?php if ($image): ?>
          <img src="<?= $image->url() ?>" alt="<?= $image->alt()->esc() ?>">
        <?php endif ?>
      </div>
    <?php endforeach ?>
  </div>
</div>
