<?php
$title = $block->title()->or('TITOLO EVENTO');
$image = $block->image()->toFile();
$date  = $block->date()->or('11/02/2027');
$text  = $block->text();
?>
<div class="nm-singolo-evento">
  <h1 class="nm-singolo-evento__heading"><?= $title->esc() ?></h1>

  <div class="nm-singolo-evento__grid">
    <div class="nm-singolo-evento__poster">
      <div class="nm-singolo-evento__media">
        <?php if ($image): ?>
          <img src="<?= $image->url() ?>" alt="<?= $image->alt()->or($title)->esc() ?>">
        <?php endif ?>
      </div>
    </div>

    <div class="nm-singolo-evento__content">
      <?php if ($date->isNotEmpty()): ?>
        <div class="nm-singolo-evento__date"><?= $date->esc() ?></div>
      <?php endif ?>

      <?php if ($text->isNotEmpty()): ?>
        <div class="nm-singolo-evento__body">
          <?= $text->kt() ?>
        </div>
      <?php endif ?>
    </div>
  </div>
</div>
