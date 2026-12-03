<?php
$heading = $block->heading()->or('EVENTI');
$tagsRaw = $block->tags()->or('INCONTRI, MOSTRE, WORKSHOP')->value();
$tags = array_filter(array_map('trim', explode(',', $tagsRaw)));
$items = $block->items()->toStructure();

$cards = [];
if ($items->isNotEmpty()) {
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
} else {
  $defaults = ['INCONTRI', 'MOSTRE', 'WORKSHOP', 'INCONTRI'];
  for ($i = 0; $i < 4; $i++) {
    $cards[] = [
      'image'    => null,
      'title'    => 'Titolo evento',
      'detail'   => 'Tipologia / Ospite',
      'date'     => '11/02/2027',
      'category' => $defaults[$i],
      'url'      => null,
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

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const val = btn.dataset.nmFilter;
        active = active === val ? null : val;
        buttons.forEach((b) => {
          const isOn = b.dataset.nmFilter === active;
          b.classList.toggle('is-active', isOn);
          b.setAttribute('aria-pressed', isOn ? 'true' : 'false');
        });
        cards.forEach((card) => {
          card.style.display = !active || card.dataset.nmCategory === active ? '' : 'none';
        });
      });
    });
  });
})();
</script>
