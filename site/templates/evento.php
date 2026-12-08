<?php
$image = $page->content()->get('cover')->toFile() ?? $page->image();
$tag = strtoupper((string)$page->category()->or('INCONTRI')->value());
$isWorkshop = $tag === 'WORKSHOP';
$sections = $isWorkshop ? $page->sections()->toStructure() : new \Kirby\Cms\Structure();
$eventiUrl = $site->find('eventi-risma')?->url() ?? '';
$tagHref = $eventiUrl ? $eventiUrl . '?tag=' . rawurlencode($tag) : '';
?>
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

    <div class="nm-singolo-evento">
      <h1 class="nm-singolo-evento__heading"><?= $page->title()->esc() ?></h1>

      <div class="nm-singolo-evento__grid">
        <div class="nm-singolo-evento__poster">
          <div class="nm-singolo-evento__media">
            <?php if ($image): ?>
              <img src="<?= $image->url() ?>" alt="<?= $image->alt()->or($page->title())->esc() ?>">
            <?php endif ?>
          </div>
        </div>

        <div class="nm-singolo-evento__content">
          <?php if ($page->date()->isNotEmpty()): ?>
            <div class="nm-singolo-evento__date"><?= $page->date()->esc() ?></div>
          <?php endif ?>

          <?php if ($page->text()->isNotEmpty()): ?>
            <div class="nm-singolo-evento__body">
              <?= $page->text()->kt() ?>
            </div>
          <?php endif ?>

          <?php if ($tagHref): ?>
            <a class="nm-singolo-libro__tag" href="<?= esc($tagHref, 'attr') ?>"><?= esc($tag) ?></a>
          <?php else: ?>
            <span class="nm-singolo-libro__tag"><?= esc($tag) ?></span>
          <?php endif ?>
        </div>
      </div>
    </div>

    <?php if ($isWorkshop && $sections->isNotEmpty()): ?>
      <div class="nm-purple-strip" aria-hidden="true"></div>
      <div class="nm-griglia-testi nm-griglia-testi--purple-light">
        <div class="nm-griglia-testi__grid">
          <?php foreach ($sections as $sec): ?>
            <article class="nm-griglia-testi__item">
              <h2 class="nm-griglia-testi__title"><?= $sec->title()->or('Titolo')->esc() ?></h2>
              <?php if ($sec->text()->isNotEmpty()): ?>
                <div class="nm-griglia-testi__body"><?= $sec->text()->kt() ?></div>
              <?php endif ?>
            </article>
          <?php endforeach ?>
        </div>
      </div>
    <?php endif ?>
  </main>

  <?php snippet('footer') ?>
  <?= js('assets/js/hero-fit.js?v=' . filemtime(kirby()->root('index') . '/assets/js/hero-fit.js'), ['defer' => true]) ?>
</body>
</html>
