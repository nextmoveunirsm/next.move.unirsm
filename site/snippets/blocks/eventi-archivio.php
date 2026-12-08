<?php
$heading = $block->heading()->or('EVENTI');
$tagsRaw = $block->tags()->or('INCONTRI, MOSTRE, WORKSHOP')->value();
$tags = array_filter(array_map('trim', explode(',', $tagsRaw)));
$source = $block->source()->or('collection')->value();
$limit = $block->limit()->isNotEmpty() ? $block->limit()->toInt() : 4;

$cards = [];

if ($source === 'collection') {
  $parent = $site->find('eventi');
  if ($parent) {
    $pages = $parent->children()->listed()->flip();
    if ($limit > 0) {
      $pages = $pages->limit($limit);
    }
    foreach ($pages as $p) {
      $cards[] = [
        'image'    => $p->content()->get('cover')->toFile() ?? $p->image(),
        'title'    => $p->title()->value(),
        'detail'   => $p->detail()->value(),
        'date'     => $p->date()->value(),
        'category' => strtoupper($p->category()->or('INCONTRI')->value()),
        'url'      => $p->url(),
      ];
    }
  }
}

if (empty($cards)) {
  $items = $block->items()->toStructure();
  foreach ($items as $item) {
    $cards[] = [
      'image'    => $item->image()->toFile(),
      'title'    => $item->title()->or('Titolo evento')->value(),
      'detail'   => $item->detail()->or('Tipologia / Ospite')->value(),
      'date'     => $item->date()->or('11/02/2027')->value(),
      'category' => strtoupper($item->category()->or('INCONTRI')->value()),
      'url'      => $item->link()->toUrl(),
    ];
  }
}
?>
<div class="nm-eventi-archivio" data-nm-filter-group>
  <h1 class="nm-eventi-archivio__heading"><?= $heading->esc() ?></h1>

  <?php if (!empty($tags)): ?>
    <div class="nm-eventi-archivio__tags" role="group" aria-label="Filtra eventi">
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

  <div class="nm-vetrina__grid">
    <?php foreach ($cards as $index => $card): ?>
      <?php
      $tag = $card['url'] ? 'a' : 'article';
      $frameClass = ($index % 2 === 0) ? 'nm-vetrina__poster--purple' : 'nm-vetrina__poster--green';
      ?>
      <<?= $tag ?>
        class="nm-vetrina__card"
        data-nm-category="<?= esc($card['category'], 'attr') ?>"
        <?= $card['url'] ? 'href="' . esc($card['url'], 'attr') . '"' : '' ?>
      >
        <div class="nm-vetrina__poster <?= $frameClass ?>">
          <div class="nm-vetrina__poster-inner">
            <?php if ($card['image']): ?>
              <img src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['title'])->esc() ?>">
            <?php endif ?>
          </div>
        </div>

        <div class="nm-vetrina__info">
          <div class="nm-vetrina__title"><?= esc($card['title']) ?></div>
          <?php if (!empty($card['detail'])): ?>
            <div class="nm-vetrina__detail"><?= esc($card['detail']) ?></div>
          <?php endif ?>
          <?php if (!empty($card['date'])): ?>
            <div class="nm-vetrina__date"><?= esc($card['date']) ?></div>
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
      if (matchingBtn) applyFilter(normalized);
    }
  });
})();
</script>
