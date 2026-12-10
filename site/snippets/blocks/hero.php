<?php
$video = $block->video()->toFile();
$image = $block->image()->toFile();
if (!$video && $image && $image->type() === 'video') {
  $video = $image;
  $image = null;
}
$hasMedia = (bool)($video || $image);
$title = $block->title();
$date = (string)$block->date()->value();
$titleColor = $block->titleColor()->or('white')->value();

// If a specific tournament is requested via ?torneo=slug, automatically show its date and cover image
$requestedSlug = get('torneo');
if ($requestedSlug) {
  $torneo = $site->find('tornei/' . $requestedSlug);
  if ($torneo) {
    if ($date !== '' && $torneo->date()->isNotEmpty()) {
      $date = (string)$torneo->date()->value();
    }
    $torneoCover = $torneo->content()->get('cover')->toFile() ?? $torneo->image();
    if ($torneoCover) {
      $image = $torneoCover;
      $hasMedia = true;
    }
  }
}

// Build green metadata lines above title (optional)
$metaLines = [];
if ($block->showSelectionsDate()->toBool()) {
  $selectionsDate = '';
  $dmPage = $site->find('deathmatch');
  if ($dmPage) {
    foreach ($dmPage->layout()->toLayouts() as $layout) {
      foreach ($layout->columns() as $col) {
        foreach ($col->blocks()->filterBy('type', 'tabella-match') as $tmBlock) {
          $tmItems = $tmBlock->items()->toStructure();
          foreach ($tmItems as $item) {
            $haystack = mb_strtolower($item->heading()->value() . ' ' . $item->text()->value(), 'UTF-8');
            if (str_contains($haystack, 'selezion')) {
              $selectionsDate = trim((string)$item->date()->value());
              break 4;
            }
          }
          if ($selectionsDate === '' && $tmItems->count() >= 3) {
            $selectionsDate = trim((string)$tmItems->nth(2)->date()->value());
          }
        }
      }
    }
  }
  if ($selectionsDate !== '') {
    $metaLines[] = 'Selezioni: ' . $selectionsDate;
  }
}

$rawMeta = trim((string)$block->metaLines()->value());
if ($rawMeta !== '') {
  foreach (preg_split('/\r\n|\r|\n/', $rawMeta) as $line) {
    $line = trim($line);
    if ($line !== '') {
      $metaLines[] = $line;
    }
  }
}
?>
<div class="nm-hero nm-hero--title-<?= esc($titleColor, 'attr') ?><?= $hasMedia ? ' nm-hero--has-image' : '' ?>">
  <?php if ($video): ?>
    <video
      class="nm-hero__video"
      src="<?= $video->url() ?>"
      <?= $image ? 'poster="' . esc($image->url(), 'attr') . '"' : '' ?>
      autoplay
      muted
      loop
      playsinline
    ></video>
  <?php elseif ($image): ?>
    <img class="nm-hero__image" src="<?= $image->url() ?>" alt="<?= $image->alt()->or($title)->esc() ?>">
  <?php endif ?>

  <div class="nm-hero__titles">
    <?php if (!empty($metaLines)): ?>
      <div class="nm-hero__meta">
        <?php foreach ($metaLines as $mLine): ?>
          <div><?= esc($mLine) ?></div>
        <?php endforeach ?>
      </div>
    <?php endif ?>

    <?php if ($title->isNotEmpty()): ?>
      <h1 class="nm-hero__title"><span class="nm-hero__title-text"><?= $title->esc() ?></span></h1>
    <?php endif ?>

    <?php if ($date !== ''): ?>
      <div class="nm-hero__date"><?= esc($date) ?></div>
    <?php endif ?>
  </div>
</div>
