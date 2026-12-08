<?php
$heading = $block->heading()->or('EVENTI');
$tagsRaw = $block->tags()->or('INCONTRI, MOSTRE, WORKSHOP')->value();
$tags = array_filter(array_map('trim', explode(',', $tagsRaw)));
$source = $block->source()->or('collection')->value();
$limit = $block->limit()->isNotEmpty() ? $block->limit()->toInt() : 0;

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
    $allPages = array_values($parent->children()->listed()->data());
    $indexed = [];
    foreach ($allPages as $idx => $p) {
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
<div class="nm-eventi-archivio nm-eventi-archivio--carousel" data-nm-filter-group>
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

  <div class="nm-vetrina__grid nm-vetrina__grid--carousel" data-nm-drag-scroll>
    <?php foreach ($cards as $index => $card): ?>
      <?php
      $tag = $card['url'] ? 'a' : 'article';
      $frameClass = ($index % 2 === 0) ? 'nm-vetrina__poster--purple' : 'nm-vetrina__poster--green';
      ?>
      <<?= $tag ?>
        class="nm-vetrina__card"
        data-nm-category="<?= esc($card['category'], 'attr') ?>"
        draggable="false"
        <?= $card['url'] ? 'href="' . esc($card['url'], 'attr') . '"' : '' ?>
      >
        <div class="nm-vetrina__poster <?= $frameClass ?>">
          <div class="nm-vetrina__poster-inner">
            <?php if ($card['image']): ?>
              <img src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['title'])->esc() ?>" draggable="false">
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
    const track = group.querySelector('[data-nm-drag-scroll]');
    let active = null;

    const applyFilter = (val) => {
      active = val;
      buttons.forEach((b) => {
        const isOn = b.dataset.nmFilter === active;
        b.classList.toggle('is-active', isOn);
        b.setAttribute('aria-pressed', isOn ? 'true' : 'false');
      });
      let visibleIndex = 0;
      cards.forEach((card) => {
        const show = !active || card.dataset.nmCategory === active;
        card.style.display = show ? '' : 'none';
        if (show) {
          const poster = card.querySelector('.nm-vetrina__poster');
          if (poster) {
            poster.classList.toggle('nm-vetrina__poster--purple', visibleIndex % 2 === 0);
            poster.classList.toggle('nm-vetrina__poster--green', visibleIndex % 2 !== 0);
          }
          visibleIndex++;
        }
      });
      if (track) track.scrollLeft = 0;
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
