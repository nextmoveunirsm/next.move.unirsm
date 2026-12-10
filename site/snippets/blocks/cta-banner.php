<?php
$logo = $site->logo()->toFile();
$collageFiles = $block->images()->toFiles();
$legacyImage = $block->image()->toFile();
$purpleTint = $block->purpleTint()->isNotEmpty() ? $block->purpleTint()->toBool() : true;
$buttonLabel = $block->buttonLabel()->or('ISCRIVITI AL PROSSIMO DEATHMATCH');
$url = $block->link()->toUrl();

$slots = [];
if ($collageFiles->isNotEmpty()) {
  $list = array_values($collageFiles->data());
  for ($i = 0; $i < 6; $i++) {
    $slots[] = $list[$i] ?? null;
  }
}
$hasCollage = !empty($slots);
$hasAnyImage = $hasCollage || (bool)$legacyImage;
?>
<div class="nm-cta-banner<?= $hasAnyImage ? ' nm-cta-banner--has-image' : '' ?><?= ($hasAnyImage && $purpleTint) ? ' nm-cta-banner--purple-tint' : '' ?>">
  <?php if ($hasCollage): ?>
    <div class="nm-cta-banner__collage" aria-hidden="true">
      <?php foreach ($slots as $idx => $img): ?>
        <div class="nm-cta-banner__slot nm-cta-banner__slot--<?= $idx + 1 ?>">
          <?php if ($img): ?>
            <img src="<?= $img->url() ?>" alt="<?= $img->alt()->esc() ?>">
          <?php endif ?>
        </div>
      <?php endforeach ?>
    </div>
  <?php elseif ($legacyImage): ?>
    <img class="nm-cta-banner__bg" src="<?= $legacyImage->url() ?>" alt="<?= $legacyImage->alt()->esc() ?>">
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
