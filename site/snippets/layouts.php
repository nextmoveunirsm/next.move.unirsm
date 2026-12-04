<?php
$layouts = $field->toLayouts();
?>
<?php if ($layouts->isNotEmpty()): ?>
  <?php foreach ($layouts as $layout): ?>
    <?php
    $bg = $layout->attrs()->background()->or('white')->value();
    $sectionId = $layout->attrs()->id()->value();
    $columns = $layout->columns();
    $firstBlockType = $columns->count() === 1 && $columns->first()->blocks()->count() === 1
      ? $columns->first()->blocks()->first()->type()
      : null;
    if (in_array($firstBlockType, ['header', 'footer', 'breadcrumb', 'striscia-viola-gradiente'], true)) {
      continue;
    }
    $isFullBleed = in_array($firstBlockType, ['breadcrumb', 'striscia-viola-gradiente', 'hero', 'striscia-viola', 'testo-con-immagine', 'classifica', 'tabella-match', 'griglia-box', 'archivio-tornei', 'risma-griglia', 'risma-vetrina', 'risma-bookshop', 'risma-negozio', 'eventi-archivio', 'bookshop-archivio', 'negozio-archivio', 'singolo-evento', 'singolo-libro', 'singolo-oggetto', 'about-contatti', 'about-nextmove', 'griglia-testi', 'titolo-testo', 'colonne-testo', 'countdown', 'cta-banner', 'footer'], true);
    ?>
    <section
      class="layout-section layout-section--<?= esc($bg, 'attr') ?><?= $isFullBleed ? ' layout-section--hero' : '' ?>"
      <?= $sectionId ? 'id="' . esc($sectionId, 'attr') . '"' : '' ?>
    >
      <div class="layout-grid">
        <?php foreach ($layout->columns() as $column): ?>
          <div class="layout-column" style="--span: <?= $column->span() ?>">
            <?php foreach ($column->blocks() as $block): ?>
              <div class="block block-<?= esc($block->type(), 'attr') ?>">
                <?= $block ?>
              </div>
            <?php endforeach ?>
          </div>
        <?php endforeach ?>
      </div>
    </section>
  <?php endforeach ?>
<?php endif ?>
