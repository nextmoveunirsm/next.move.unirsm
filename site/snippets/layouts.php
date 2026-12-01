<?php
$layouts = $field->toLayouts();
?>
<?php if ($layouts->isNotEmpty()): ?>
  <?php foreach ($layouts as $layout): ?>
    <?php
    $bg = $layout->attrs()->background()->or('white')->value();
    $sectionId = $layout->attrs()->id()->value();
    ?>
    <section
      class="layout-section layout-section--<?= esc($bg, 'attr') ?>"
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
<?php else: ?>
  <section class="page-empty">
    <h1><?= $page->title()->esc() ?></h1>
  </section>
<?php endif ?>
