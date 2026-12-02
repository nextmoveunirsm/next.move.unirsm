<?php
$backLabel = $block->backLabel()->or('HOME');
$backUrl = $block->backLink()->toUrl() ?: $site->url();
$currentLabel = $block->currentLabel()->isNotEmpty()
  ? $block->currentLabel()
  : $page->title();
?>
<nav class="nm-breadcrumb" aria-label="Percorso di navigazione">
  <a class="nm-breadcrumb__back" href="<?= esc($backUrl, 'attr') ?>">
    <?= $backLabel->esc() ?>
  </a>
  <span class="nm-breadcrumb__arrow" aria-hidden="true">→</span>
  <span class="nm-breadcrumb__current" aria-current="page">
    <?= $currentLabel->esc() ?>
  </span>
</nav>
