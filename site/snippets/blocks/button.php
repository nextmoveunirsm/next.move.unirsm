<?php
$url = $block->link()->toUrl();
$label = $block->label();
$style = $block->style()->or('green')->value();
$newTab = $block->newTab()->toBool();
?>
<?php if ($url && $label->isNotEmpty()): ?>
<div class="block-button-wrap">
  <a
    class="nm-button nm-button--<?= esc($style, 'attr') ?>"
    href="<?= esc($url, 'attr') ?>"
    <?= $newTab ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
  >
    <?= $label->esc() ?>
  </a>
</div>
<?php endif ?>
