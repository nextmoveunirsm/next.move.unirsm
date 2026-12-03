<?php
$backLabel = $block->backLabel()->or('HOME');
$backUrl = $block->backLink()->toUrl() ?: $site->url();
$middleLabel = $block->middleLabel();
$middleUrl = $block->middleLink()->toUrl();
$thirdLabel = $block->thirdLabel();
$thirdUrl = $block->thirdLink()->toUrl();
$currentLabel = $block->currentLabel()->isNotEmpty()
  ? $block->currentLabel()
  : $page->title();
?>
<nav class="nm-breadcrumb" aria-label="Percorso di navigazione">
  <a class="nm-breadcrumb__back" href="<?= esc($backUrl, 'attr') ?>">
    <?= $backLabel->esc() ?>
  </a>
  <span class="nm-breadcrumb__arrow" aria-hidden="true">→</span>
  <?php if ($middleLabel->isNotEmpty()): ?>
    <?php if ($middleUrl): ?>
      <a class="nm-breadcrumb__back" href="<?= esc($middleUrl, 'attr') ?>">
        <?= $middleLabel->esc() ?>
      </a>
    <?php else: ?>
      <span class="nm-breadcrumb__back"><?= $middleLabel->esc() ?></span>
    <?php endif ?>
    <span class="nm-breadcrumb__arrow" aria-hidden="true">→</span>
  <?php endif ?>
  <?php if ($thirdLabel->isNotEmpty()): ?>
    <?php if ($thirdUrl): ?>
      <a class="nm-breadcrumb__back" href="<?= esc($thirdUrl, 'attr') ?>">
        <?= $thirdLabel->esc() ?>
      </a>
    <?php else: ?>
      <span class="nm-breadcrumb__back"><?= $thirdLabel->esc() ?></span>
    <?php endif ?>
    <span class="nm-breadcrumb__arrow" aria-hidden="true">→</span>
  <?php endif ?>
  <span class="nm-breadcrumb__current" aria-current="page">
    <?= $currentLabel->esc() ?>
  </span>
</nav>
