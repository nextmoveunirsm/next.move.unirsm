<?php
$image = $page->content()->get('cover')->toFile() ?? $page->image();
$tag = strtoupper((string)$page->category()->or('DESIGN')->value());
$bookshopUrl = $site->find('bookshop-risma')?->url() ?? '';
$tagHref = $bookshopUrl ? $bookshopUrl . '?tag=' . rawurlencode($tag) : '';

$libriParent = $site->find('libri');
$related = $libriParent
  ? $libriParent->children()->listed()->not($page)->flip()->limit(6)
  : new \Kirby\Cms\Pages();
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

    <div class="nm-singolo-libro">
      <?php if ($page->author()->isNotEmpty()): ?>
        <div class="nm-singolo-libro__author"><?= $page->author()->esc() ?></div>
      <?php endif ?>

      <h1 class="nm-singolo-libro__heading"><?= $page->title()->esc() ?></h1>

      <div class="nm-singolo-libro__grid">
        <div class="nm-singolo-libro__frame">
          <div class="nm-singolo-libro__cover">
            <?php if ($image): ?>
              <img src="<?= $image->url() ?>" alt="<?= $image->alt()->or($page->title())->esc() ?>">
            <?php endif ?>
          </div>
        </div>

        <div class="nm-singolo-libro__content">
          <div class="nm-singolo-libro__top">
            <?php if ($page->text()->isNotEmpty()): ?>
              <div class="nm-singolo-libro__body"><?= $page->text()->kt() ?></div>
            <?php endif ?>

            <?php if ($tagHref): ?>
              <a class="nm-singolo-libro__tag" href="<?= esc($tagHref, 'attr') ?>"><?= esc($tag) ?></a>
            <?php else: ?>
              <span class="nm-singolo-libro__tag"><?= esc($tag) ?></span>
            <?php endif ?>
          </div>

          <div class="nm-singolo-libro__details">
            <div class="nm-singolo-libro__details-heading">Dettagli prodotto</div>
            <div class="nm-singolo-libro__details-grid">
              <div class="nm-singolo-libro__details-col">
                <?php if ($page->publisher()->isNotEmpty()): ?>
                  <div><strong>Editore:</strong> <?= $page->publisher()->esc() ?></div>
                <?php endif ?>
                <?php if ($page->language()->isNotEmpty()): ?>
                  <div><strong>Lingua:</strong> <?= $page->language()->esc() ?></div>
                <?php endif ?>
              </div>
              <div class="nm-singolo-libro__details-col">
                <?php if ($page->pages()->isNotEmpty()): ?>
                  <div><strong>Lunghezza stampa:</strong> <?= $page->pages()->esc() ?></div>
                <?php endif ?>
                <?php if ($page->dimensions()->isNotEmpty()): ?>
                  <div><strong>Dimensioni:</strong> <?= $page->dimensions()->esc() ?></div>
                <?php endif ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="nm-purple-strip" aria-hidden="true"></div>

    <?php if ($related->isNotEmpty()): ?>
      <div class="nm-bookshop nm-vetrina--purple-light">
        <div class="nm-vetrina__header">
          <h3 class="nm-vetrina__heading nm-vetrina__heading--purple">Libri consigliati</h3>
        </div>
        <div class="nm-bookshop__grid">
          <?php foreach ($related as $rel): ?>
            <?php $relImg = $rel->content()->get('cover')->toFile() ?? $rel->image(); ?>
            <a class="nm-bookshop__card" href="<?= esc($rel->url(), 'attr') ?>">
              <div class="nm-bookshop__frame">
                <div class="nm-bookshop__cover">
                  <?php if ($relImg): ?>
                    <img src="<?= $relImg->url() ?>" alt="<?= $relImg->alt()->or($rel->title())->esc() ?>">
                  <?php endif ?>
                </div>
              </div>
              <div class="nm-vetrina__info">
                <div class="nm-vetrina__title"><?= $rel->author()->or('Autore')->esc() ?></div>
                <div class="nm-vetrina__detail"><?= $rel->title()->esc() ?></div>
                <div class="nm-vetrina__date"><?= $rel->price()->or('€ 20,00')->esc() ?></div>
              </div>
            </a>
          <?php endforeach ?>
        </div>
      </div>
    <?php endif ?>
  </main>

  <?php snippet('footer') ?>
  <?= js('assets/js/hero-fit.js?v=' . filemtime(kirby()->root('index') . '/assets/js/hero-fit.js'), ['defer' => true]) ?>
</body>
</html>
