<?php
$label = $block->label()->or('SCOPRI DI PIÙ');
$url = $block->link()->toUrl();
?>
<?php if ($url): ?>
  <a class="nm-scopri-btn" href="<?= esc($url, 'attr') ?>">
    <span class="nm-scopri-btn__label"><?= $label->esc() ?></span>
    <span class="nm-scopri-btn__arrow" aria-hidden="true">→</span>
  </a>
<?php else: ?>
  <span class="nm-scopri-btn">
    <span class="nm-scopri-btn__label"><?= $label->esc() ?></span>
    <span class="nm-scopri-btn__arrow" aria-hidden="true">→</span>
  </span>
<?php endif ?>
