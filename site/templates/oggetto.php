<?php
$image = $page->content()->get('cover')->toFile() ?? $page->image();
$tag = strtoupper((string)$page->category()->or('PRODOTTI')->value());
$negozioUrl = $site->find('negozio-risma')?->url() ?? '';
$tagHref = $negozioUrl ? $negozioUrl . '?tag=' . rawurlencode($tag) : '';

$oggettiParent = $site->find('oggetti');
$related = $oggettiParent
  ? $oggettiParent->children()->listed()->not($page)->flip()->limit(3)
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
        <div class="nm-singolo-libro__frame nm-singolo-libro__frame--purple">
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

          <?php
          $isFilled = static function ($field): bool {
            $val = trim((string)$field->value());
            return $val !== '' && strcasecmp($val, 'non specificato') !== 0 && $val !== '-';
          };
          $hasProducer   = $isFilled($page->producer());
          $hasDimensions = $isFilled($page->dimensions());
          $hasMaterials  = $isFilled($page->materials());
          $hasWeight     = $isFilled($page->weight());
          $hasCol1       = $hasProducer || $hasDimensions;
          $hasCol2       = $hasMaterials || $hasWeight;
          ?>
          <?php if ($hasCol1 || $hasCol2): ?>
            <div class="nm-singolo-libro__details">
              <div class="nm-singolo-libro__details-heading">Dettagli prodotto</div>
              <div class="nm-singolo-libro__details-grid">
                <?php if ($hasCol1): ?>
                  <div class="nm-singolo-libro__details-col">
                    <?php if ($hasProducer): ?>
                      <div><strong>Produttore:</strong> <?= $page->producer()->esc() ?></div>
                    <?php endif ?>
                    <?php if ($hasDimensions): ?>
                      <div><strong>Dimensioni:</strong> <?= $page->dimensions()->esc() ?></div>
                    <?php endif ?>
                  </div>
                <?php endif ?>
                <?php if ($hasCol2): ?>
                  <div class="nm-singolo-libro__details-col">
                    <?php if ($hasMaterials): ?>
                      <div><strong>Materiali:</strong> <?= $page->materials()->esc() ?></div>
                    <?php endif ?>
                    <?php if ($hasWeight): ?>
                      <div><strong>Peso:</strong> <?= $page->weight()->esc() ?></div>
                    <?php endif ?>
                  </div>
                <?php endif ?>
              </div>
            </div>
          <?php endif ?>
        </div>
      </div>
    </div>

    <div class="nm-purple-strip" aria-hidden="true"></div>

    <?php if ($related->isNotEmpty()): ?>
      <div class="nm-negozio nm-vetrina--purple-light">
        <div class="nm-vetrina__header">
          <h3 class="nm-vetrina__heading nm-vetrina__heading--purple">Guarda anche</h3>
        </div>
        <div class="nm-negozio__grid nm-negozio__grid--3">
          <?php foreach ($related as $rel): ?>
            <?php $relImg = $rel->content()->get('cover')->toFile() ?? $rel->image(); ?>
            <a class="nm-negozio__card" href="<?= esc($rel->url(), 'attr') ?>">
              <div class="nm-negozio__frame">
                <div class="nm-negozio__media">
                  <?php if ($relImg): ?>
                    <img src="<?= $relImg->url() ?>" alt="<?= $relImg->alt()->or($rel->title())->esc() ?>">
                  <?php endif ?>
                </div>
              </div>
              <div class="nm-vetrina__info">
                <div class="nm-vetrina__title"><?= $rel->author()->or('Autore')->esc() ?></div>
                <div class="nm-vetrina__detail"><?= $rel->title()->esc() ?></div>
                <div class="nm-vetrina__date"><?= $rel->price()->or('€ 25,00')->esc() ?></div>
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
