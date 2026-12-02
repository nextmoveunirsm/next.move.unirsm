<?php
$columns = $block->columns()->toStructure();
?>
<?php if ($columns->isNotEmpty()): ?>
<div class="nm-four-cols">
  <div class="nm-four-cols__grid">
    <?php foreach ($columns as $col): ?>
      <div class="nm-four-cols__item">
        <?php if ($col->heading()->isNotEmpty()): ?>
          <h4 class="nm-four-cols__heading"><?= nl2br($col->heading()->esc()) ?></h4>
        <?php endif ?>
        <?php if ($col->text()->isNotEmpty()): ?>
          <div class="nm-four-cols__text"><?= $col->text()->kt() ?></div>
        <?php endif ?>
      </div>
    <?php endforeach ?>
  </div>
</div>
<?php endif ?>
