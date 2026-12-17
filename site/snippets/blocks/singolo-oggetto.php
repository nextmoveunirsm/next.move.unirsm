<?php
$author         = $block->author()->or('Autore');
$title          = $block->title()->or('NOME OGGETTO');
$image          = $block->image()->toFile();
$text           = $block->text();
$tag            = $block->tag();
$tagBaseUrl     = $block->tagLink()->toUrl() ?: ($site->find('negozio-risma')?->url() ?? '');
$tagHref        = ($tag->isNotEmpty() && $tagBaseUrl)
  ? $tagBaseUrl . (str_contains($tagBaseUrl, '?') ? '&' : '?') . 'tag=' . rawurlencode(strtoupper($tag->value()))
  : '';
$detailsHeading = $block->detailsHeading()->or('Dettagli prodotto');
$producer       = $block->producer();
$dimensions     = $block->dimensions();
$materials      = $block->materials();
$weight         = $block->weight();
?>
<div class="nm-singolo-libro">
  <?php if ($author->isNotEmpty()): ?>
    <div class="nm-singolo-libro__author"><?= $author->esc() ?></div>
  <?php endif ?>

  <h1 class="nm-singolo-libro__heading"><?= $title->esc() ?></h1>

  <div class="nm-singolo-libro__grid">
    <div class="nm-singolo-libro__frame nm-singolo-libro__frame--purple">
      <div class="nm-singolo-libro__cover">
        <?php if ($image): ?>
          <img src="<?= $image->url() ?>" alt="<?= $image->alt()->or($title)->esc() ?>">
        <?php endif ?>
      </div>
    </div>

    <div class="nm-singolo-libro__content">
      <div class="nm-singolo-libro__top">
        <?php if ($text->isNotEmpty()): ?>
          <div class="nm-singolo-libro__body">
            <?= $text->kt() ?>
          </div>
        <?php endif ?>

        <?php if ($tag->isNotEmpty()): ?>
          <?php if ($tagHref): ?>
            <a class="nm-singolo-libro__tag" href="<?= esc($tagHref, 'attr') ?>"><?= esc(strtoupper($tag->value())) ?></a>
          <?php else: ?>
            <span class="nm-singolo-libro__tag"><?= esc(strtoupper($tag->value())) ?></span>
          <?php endif ?>
        <?php endif ?>
      </div>

      <?php
      $isFilled = static function ($field): bool {
        $val = trim((string)$field->value());
        return $val !== '' && strcasecmp($val, 'non specificato') !== 0 && $val !== '-';
      };
      $hasProducer   = $isFilled($producer);
      $hasDimensions = $isFilled($dimensions);
      $hasMaterials  = $isFilled($materials);
      $hasWeight     = $isFilled($weight);
      $hasCol1       = $hasProducer || $hasDimensions;
      $hasCol2       = $hasMaterials || $hasWeight;
      ?>
      <?php if ($hasCol1 || $hasCol2): ?>
        <div class="nm-singolo-libro__details">
          <div class="nm-singolo-libro__details-heading"><?= $detailsHeading->esc() ?></div>
          <div class="nm-singolo-libro__details-grid">
            <?php if ($hasCol1): ?>
              <div class="nm-singolo-libro__details-col">
                <?php if ($hasProducer): ?>
                  <div><strong>Produttore:</strong> <?= $producer->esc() ?></div>
                <?php endif ?>
                <?php if ($hasDimensions): ?>
                  <div><strong>Dimensioni:</strong> <?= $dimensions->esc() ?></div>
                <?php endif ?>
              </div>
            <?php endif ?>
            <?php if ($hasCol2): ?>
              <div class="nm-singolo-libro__details-col">
                <?php if ($hasMaterials): ?>
                  <div><strong>Materiali:</strong> <?= $materials->esc() ?></div>
                <?php endif ?>
                <?php if ($hasWeight): ?>
                  <div><strong>Peso:</strong> <?= $weight->esc() ?></div>
                <?php endif ?>
              </div>
            <?php endif ?>
          </div>
        </div>
      <?php endif ?>
    </div>
  </div>
</div>
