<?php
$heading = $block->heading();
$bg = $block->background()->or('purple-light')->value();
$ctaLabel = $block->ctaLabel();
$ctaUrl = $block->ctaLink()->toUrl();
$source = $block->source()->or('collection')->value();
$categoryFilter = strtoupper(trim((string)$block->categoryFilter()->value()));
$limit = $block->limit()->isNotEmpty() ? $block->limit()->toInt() : 4;
$isCarousel = $block->carousel()->toBool();

$parseEventDate = static function (string $raw): int {
  $raw = trim($raw);
  if ($raw === '') return 0;
  foreach (['d/m/Y', 'd-m-Y', 'd.m.Y', 'Y-m-d'] as $fmt) {
    $dt = \DateTimeImmutable::createFromFormat('!' . $fmt, $raw);
    if ($dt !== false) {
      return $dt->getTimestamp();
    }
  }
  $ts = strtotime($raw);
  return $ts !== false ? $ts : 0;
};

$cards = [];

if ($source === 'collection') {
  $parent = $site->find('eventi');
  if ($parent) {
    $pages = $parent->children()->listed();
    if ($categoryFilter !== '') {
      $pages = $pages->filter(fn($p) => strtoupper((string)$p->category()->value()) === $categoryFilter);
    }
    $indexed = [];
    foreach (array_values($pages->data()) as $idx => $p) {
      $indexed[] = [
        'page' => $p,
        'ts'   => $parseEventDate((string)$p->date()->value()),
        'idx'  => $idx,
      ];
    }
    usort($indexed, static function ($a, $b) {
      if ($a['ts'] !== $b['ts']) {
        return $b['ts'] <=> $a['ts'];
      }
      return $b['idx'] <=> $a['idx'];
    });
    if ($limit > 0) {
      $indexed = array_slice($indexed, 0, $limit);
    }
    foreach ($indexed as $row) {
      $p = $row['page'];
      $cards[] = [
        'image'  => $p->content()->get('cover')->toFile() ?? $p->image(),
        'title'  => $p->title()->value(),
        'detail' => $p->detail()->value(),
        'date'   => $p->date()->value(),
        'url'    => $p->url(),
      ];
    }
  }
}

if (empty($cards)) {
  $items = $block->items()->toStructure();
  foreach ($items as $item) {
    $cards[] = [
      'image'  => $item->image()->toFile(),
      'title'  => $item->title()->or('Titolo evento')->value(),
      'detail' => $item->detail()->or('Tipologia / Ospite')->value(),
      'date'   => $item->date()->or('11/02/2027')->value(),
      'url'    => $item->link()->toUrl(),
    ];
  }
}
?>
<div class="nm-vetrina nm-vetrina--<?= esc($bg, 'attr') ?><?= $isCarousel ? ' nm-vetrina--carousel' : '' ?>">
  <?php if ($heading->isNotEmpty() || $ctaLabel->isNotEmpty()): ?>
    <div class="nm-vetrina__header">
      <?php if ($heading->isNotEmpty()): ?>
        <h3 class="nm-vetrina__heading"><?= $heading->esc() ?></h3>
      <?php endif ?>

      <?php if ($ctaLabel->isNotEmpty()): ?>
        <?php if ($ctaUrl): ?>
          <a class="nm-scopri-btn" href="<?= esc($ctaUrl, 'attr') ?>">
            <span class="nm-scopri-btn__label"><?= $ctaLabel->esc() ?></span>
            <span class="nm-scopri-btn__arrow" aria-hidden="true">→</span>
          </a>
        <?php else: ?>
          <span class="nm-scopri-btn">
            <span class="nm-scopri-btn__label"><?= $ctaLabel->esc() ?></span>
            <span class="nm-scopri-btn__arrow" aria-hidden="true">→</span>
          </span>
        <?php endif ?>
      <?php endif ?>
    </div>
  <?php endif ?>

  <div class="nm-vetrina__grid<?= $isCarousel ? ' nm-vetrina__grid--carousel' : '' ?>"<?= $isCarousel ? ' data-nm-drag-scroll' : '' ?>>
    <?php foreach ($cards as $index => $card): ?>
      <?php
      $tag = $card['url'] ? 'a' : 'article';
      $frameClass = ($index % 2 === 0) ? 'nm-vetrina__poster--purple' : 'nm-vetrina__poster--green';
      ?>
      <<?= $tag ?> class="nm-vetrina__card"<?= $card['url'] ? ' href="' . esc($card['url'], 'attr') . '"' : '' ?><?= $isCarousel ? ' draggable="false"' : '' ?>>
        <div class="nm-vetrina__poster <?= $frameClass ?>">
          <div class="nm-vetrina__poster-inner">
            <?php if ($card['image']): ?>
              <img src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['title'])->esc() ?>"<?= $isCarousel ? ' draggable="false"' : '' ?>>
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
<?php if ($isCarousel): ?>
<script>
(() => {
  document.querySelectorAll('[data-nm-drag-scroll]').forEach((track) => {
    if (track.dataset.nmDragBound) return;
    track.dataset.nmDragBound = '1';

    let isDown = false;
    let startX = 0;
    let startScrollLeft = 0;
    let moved = false;
    let blockClickUntil = 0;

    track.addEventListener('pointerdown', (e) => {
      if (e.pointerType === 'mouse' && e.button !== 0) return;
      isDown = true;
      moved = false;
      startX = e.clientX;
      startScrollLeft = track.scrollLeft;
    });

    window.addEventListener('pointermove', (e) => {
      if (!isDown) return;
      const dx = e.clientX - startX;
      if (!moved && Math.abs(dx) > 6) {
        moved = true;
        track.classList.add('is-dragging');
      }
      if (moved) {
        e.preventDefault();
        track.scrollLeft = startScrollLeft - dx;
      }
    });

    const endDrag = () => {
      if (!isDown) return;
      isDown = false;
      track.classList.remove('is-dragging');
      if (moved) {
        blockClickUntil = Date.now() + 250;
      }
    };

    window.addEventListener('pointerup', endDrag);
    window.addEventListener('pointercancel', endDrag);

    track.addEventListener('click', (e) => {
      if (Date.now() < blockClickUntil) {
        e.preventDefault();
        e.stopPropagation();
      }
    }, true);
  });
})();
</script>
<?php endif ?>
