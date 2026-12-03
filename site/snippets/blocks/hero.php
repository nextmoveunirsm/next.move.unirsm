<?php
$image = $block->image()->toFile();
$title = $block->title();
$date = (string)$block->date()->value();
$titleColor = $block->titleColor()->or('white')->value();

// If a specific tournament is requested via ?torneo=slug, automatically show its date
$requestedSlug = get('torneo');
if ($requestedSlug && $date !== '') {
  $torneo = $site->find('tornei/' . $requestedSlug);
  if ($torneo && $torneo->date()->isNotEmpty()) {
    $date = (string)$torneo->date()->value();
  }
}
?>
<div class="nm-hero nm-hero--title-<?= esc($titleColor, 'attr') ?><?= $image ? ' nm-hero--has-image' : '' ?>">
  <?php if ($image): ?>
    <img class="nm-hero__image" src="<?= $image->url() ?>" alt="<?= $image->alt()->or($title)->esc() ?>">
  <?php endif ?>

  <div class="nm-hero__titles">
    <?php if ($title->isNotEmpty()): ?>
      <h1 class="nm-hero__title"><span class="nm-hero__title-text"><?= $title->esc() ?></span></h1>
    <?php endif ?>

    <?php if ($date !== ''): ?>
      <div class="nm-hero__date"><?= esc($date) ?></div>
    <?php endif ?>
  </div>
</div>
