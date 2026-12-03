<?php
$heading = $block->heading()->or('NEGOZIO');
$tagsRaw = $block->tags()->or('ABBIGLIAMENTO, STAMPA, PRODOTTI')->value();
$tags = array_filter(array_map('trim', explode(',', $tagsRaw)));
$items = $block->items()->toStructure();

$cards = [];
if ($items->isNotEmpty()) {
  foreach ($items as $item) {
    $cards[] = [
      'image'      => $item->image()->toFile(),
      'author'     => $item->author()->or('Autore')->value(),
      'objectName' => $item->objectName()->or('Nome oggetto')->value(),
      'price'      => $item->price()->or('€ 25,00')->value(),
      'category'   => strtoupper($item->category()->or('ABBIGLIAMENTO')->value()),
      'url'        => $item->link()->toUrl(),
    ];
  }
} else {
  $defaults = ['ABBIGLIAMENTO', 'STAMPA', 'PRODOTTI'];
  for ($i = 0; $i < 24; $i++) {
    $cards[] = [
      'image'      => null,
      'author'     => 'Autore',
      'objectName' => 'Nome oggetto',
      'price'      => '€ 25,00',
      'category'   => $defaults[$i % 3],
      'url'        => null,
    ];
  }
}
?>
<div class="nm-negozio-archivio" data-nm-filter-group>
  <h1 class="nm-eventi-archivio__heading"><?= $heading->esc() ?></h1>

  <?php if (!empty($tags)): ?>
    <div class="nm-eventi-archivio__tags" role="group" aria-label="Filtra oggetti">
      <?php foreach ($tags as $tagLabel): ?>
        <button
          type="button"
          class="nm-eventi-archivio__tag"
          data-nm-filter="<?= esc(strtoupper($tagLabel), 'attr') ?>"
          aria-pressed="false"
        >
          <?= esc(strtoupper($tagLabel)) ?>
        </button>
      <?php endforeach ?>
    </div>
  <?php endif ?>

  <div class="nm-bookshop__grid nm-bookshop-archivio__grid">
    <?php foreach ($cards as $card): ?>
      <?php $tag = $card['url'] ? 'a' : 'article'; ?>
      <<?= $tag ?>
        class="nm-bookshop__card"
        data-nm-category="<?= esc($card['category'], 'attr') ?>"
        <?= $card['url'] ? 'href="' . esc($card['url'], 'attr') . '"' : '' ?>
      >
        <div class="nm-bookshop__frame">
          <div class="nm-bookshop__cover">
            <?php if ($card['image']): ?>
              <img src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['objectName'])->esc() ?>">
            <?php endif ?>
          </div>
        </div>

        <div class="nm-vetrina__info">
          <div class="nm-vetrina__title"><?= esc($card['author']) ?></div>
          <?php if (!empty($card['objectName'])): ?>
            <div class="nm-vetrina__detail"><?= esc($card['objectName']) ?></div>
          <?php endif ?>
          <?php if (!empty($card['price'])): ?>
            <div class="nm-vetrina__date"><?= esc($card['price']) ?></div>
          <?php endif ?>
        </div>
      </<?= $tag ?>>
    <?php endforeach ?>
  </div>
</div>
<script>
(() => {
  document.querySelectorAll('[data-nm-filter-group]').forEach((group) => {
    if (group.dataset.nmBound) return;
    group.dataset.nmBound = '1';
    const buttons = group.querySelectorAll('[data-nm-filter]');
    const cards = group.querySelectorAll('[data-nm-category]');
    let active = null;

    const applyFilter = (val) => {
      active = val;
      buttons.forEach((b) => {
        const isOn = b.dataset.nmFilter === active;
        b.classList.toggle('is-active', isOn);
        b.setAttribute('aria-pressed', isOn ? 'true' : 'false');
      });
      cards.forEach((card) => {
        card.style.display = !active || card.dataset.nmCategory === active ? '' : 'none';
      });
    };

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const val = btn.dataset.nmFilter;
        applyFilter(active === val ? null : val);
      });
    });

    const urlTag = new URLSearchParams(window.location.search).get('tag');
    if (urlTag) {
      const normalized = urlTag.trim().toUpperCase();
      const matchingBtn = Array.from(buttons).find((b) => b.dataset.nmFilter === normalized);
      if (matchingBtn) {
        applyFilter(normalized);
      }
    }
  });
})();
</script>
