<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page->title()->esc() ?> | <?= $site->title()->esc() ?></title>
  <?= css('assets/css/index.css?v=' . filemtime(kirby()->root('index') . '/assets/css/index.css')) ?>
</head>
<body>
  <?php snippet('header') ?>

  <main class="site-main">
    <?php snippet('breadcrumb') ?>
    <?php snippet('countdown') ?>
    <?php snippet('layouts', ['field' => $page->layout()]) ?>
  </main>

  <?php snippet('footer') ?>

  <?= js('assets/js/hero-fit.js?v=' . filemtime(kirby()->root('index') . '/assets/js/hero-fit.js'), ['defer' => true]) ?>
</body>
</html>
