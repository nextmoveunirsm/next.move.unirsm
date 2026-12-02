<?php
$logo = $site->logo()->toFile();
$image = $block->image()->toFile();
$buttonLabel = $block->buttonLabel()->or('ISCRIVITI AL PROSSIMO DEATHMATCH');
$url = $block->link()->toUrl();
?>
<div class="nm-cta-banner<?= $image ? ' nm-cta-banner--has-image' : '' ?>">
  <?php if ($image): ?>
    <img class="nm-cta-banner__bg" src="<?= $image->url() ?>" alt="<?= $image->alt()->esc() ?>">
  <?php endif ?>

  <div class="nm-cta-banner__content">
    <div class="nm-cta-banner__logo">
      <?php if ($logo): ?>
        <span class="nm-cta-banner__logo-mask" style="--logo-url: url('<?= $logo->url() ?>')">
          <img src="<?= $logo->url() ?>" alt="<?= $site->title()->esc() ?>">
        </span>
      <?php else: ?>
        <span class="nm-cta-banner__logo-fallback"><?= $site->title()->esc() ?></span>
      <?php endif ?>
    </div>

    <?php if ($url): ?>
      <a class="nm-cta-banner__button" href="<?= esc($url, 'attr') ?>">
        <?= $buttonLabel->esc() ?>
      </a>
    <?php else: ?>
      <span class="nm-cta-banner__button">
        <?= $buttonLabel->esc() ?>
      </span>
    <?php endif ?>
  </div>
</div>
