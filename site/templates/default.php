<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page->title()->esc() ?> | <?= $site->title()->esc() ?></title>
  <?= css('assets/css/index.css?v=' . filemtime(kirby()->root('index') . '/assets/css/index.css')) ?>
</head>
<body>
  <?php
  $hasHeaderBlock = false;
  $hasFooterBlock = false;
  foreach ($page->layout()->toLayouts() as $layout) {
    foreach ($layout->columns() as $col) {
      if ($col->blocks()->filterBy('type', 'header')->isNotEmpty()) {
        $hasHeaderBlock = true;
      }
      if ($col->blocks()->filterBy('type', 'footer')->isNotEmpty()) {
        $hasFooterBlock = true;
      }
    }
  }
  if (!$hasHeaderBlock) {
    snippet('header');
  }
  ?>

  <main class="site-main">
    <?php snippet('layouts', ['field' => $page->layout()]) ?>
  </main>

  <?php
  if (!$hasFooterBlock) {
    snippet('footer');
  }
  ?>

  <?= js('assets/js/hero-fit.js?v=' . filemtime(kirby()->root('index') . '/assets/js/hero-fit.js'), ['defer' => true]) ?>
</body>
</html>
