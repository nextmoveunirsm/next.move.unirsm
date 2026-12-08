<?php
$subtitle = $block->subtitle();
$topRows = $block->topRows()->isNotEmpty() ? $block->topRows()->toInt() : 3;
$limit = $block->limit()->isNotEmpty() ? $block->limit()->toInt() : 0;
$showDate = $block->showDate()->isNotEmpty() ? $block->showDate()->toBool() : true;
$sortBy = $block->sortBy()->or('kd')->value();
$ctaLabel = $block->ctaLabel();
$ctaUrl = $block->ctaLink()->toUrl();

// Determine data source
$source = $block->source()->value();
if (empty($source) || $source === 'players') {
  $source = 'general';
}

$torneiParent = $site->find('tornei');
$latestTournament = null;
if ($torneiParent && $torneiParent->children()->isNotEmpty()) {
  $bestTs = -1;
  foreach ($torneiParent->children() as $t) {
    $rawDate = trim((string)$t->date()->value());
    $ts = 0;
    if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $rawDate, $m)) {
      $ts = (int)sprintf('%04d%02d%02d', $m[3], $m[2], $m[1]);
    }
    if ($ts >= $bestTs) {
      $bestTs = $ts;
      $latestTournament = $t;
    }
  }
}

$tournamentPage = null;
$requestedSlug = get('torneo');
if ($source !== 'general' && $requestedSlug && $torneiParent) {
  $tournamentPage = $torneiParent->find($requestedSlug);
}
if (!$tournamentPage) {
  if ($source === 'latest') {
    $tournamentPage = $latestTournament;
  } elseif ($source === 'tournament') {
    $tournamentPage = $block->tournament()->toPage();
  }
}

$date = '';
if ($showDate) {
  if ($block->date()->isNotEmpty()) {
    $date = $block->date()->value();
  } elseif ($tournamentPage && $tournamentPage->date()->isNotEmpty()) {
    $date = $tournamentPage->date()->value();
  } elseif ($source !== 'general' && $latestTournament && $latestTournament->date()->isNotEmpty()) {
    $date = $latestTournament->date()->value();
  }
}

$items = [];

if ($source === 'general') {
  $generalePage = $site->find('giocatori');
  if ($generalePage && method_exists($generalePage, 'aggregatePlayers')) {
    $items = $generalePage->aggregatePlayers($sortBy);
  }
} elseif ($tournamentPage && method_exists($tournamentPage, 'leaderboardRows')) {
  $items = $tournamentPage->leaderboardRows($sortBy);
} else {
  $rows = $block->rows()->toStructure();
  $i = 1;
  foreach ($rows as $row) {
    $items[] = [
      'rank'      => $row->rank()->or((string)$i)->value(),
      'player'    => $row->player()->or('Player ' . $i)->value(),
      'kill'      => $row->kill()->or('00')->value(),
      'death'     => $row->death()->or('00')->value(),
      'kd'        => $row->kd()->or('0.00')->value(),
      'bestScore' => $row->bestScore()->or('000.000')->value(),
      'meleKill'  => $row->meleKill()->or('00')->value(),
      'avgLife'   => $row->avgLife()->or('00:00')->value(),
      'streak'    => $row->streak()->or('00')->value(),
      'damage'    => $row->damage()->or('00.000')->value(),
      'acc'       => $row->acc()->or('00%')->value(),
      'critAcc'   => $row->critAcc()->or('00%')->value(),
      'weapon'    => $row->weapon()->or('AK-47')->value(),
      'win'       => $row->win()->or('0')->value(),
    ];
    $i++;
  }
}

if ($limit > 0 && count($items) > $limit) {
  $items = array_slice($items, 0, $limit);
}

// Fallback to provisional rows if none exist
if (empty($items)) {
  $fallbackCount = $limit > 0 ? $limit : 10;
  for ($i = 1; $i <= $fallbackCount; $i++) {
    $items[] = [
      'rank'      => (string)$i,
      'player'    => 'Player ' . $i,
      'kill'      => '00',
      'death'     => '00',
      'kd'        => '0.00',
      'bestScore' => '000.000',
      'meleKill'  => '00',
      'avgLife'   => '00:00',
      'streak'    => '00',
      'damage'    => '00.000',
      'acc'       => '00%',
      'critAcc'   => '00%',
      'weapon'    => 'AK-47',
      'win'       => '0',
    ];
  }
}

$isTableOnly = $subtitle->isEmpty() && $ctaLabel->isEmpty();
?>
<div class="nm-classifica<?= $isTableOnly ? ' nm-classifica--table-only' : '' ?>">
  <?php if (!$isTableOnly || $date !== ''): ?>
    <div class="nm-classifica__header">
      <?php if (!$isTableOnly): ?>
        <div class="nm-classifica__title-row">
          <?php if ($subtitle->isNotEmpty()): ?>
            <h3 class="nm-subtitle nm-classifica__subtitle"><?= $subtitle->esc() ?></h3>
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
      <?php if ($date !== ''): ?>
        <div class="nm-classifica__date"><?= esc($date) ?></div>
      <?php endif ?>
    </div>
  <?php endif ?>

  <div class="nm-classifica__table-wrap">
    <div
      class="nm-classifica__table"
      role="table"
      aria-label="<?= $subtitle->or('Classifica')->esc() ?>"
      data-nm-sortable-table
      data-top-rows="<?= (int)$topRows ?>"
      data-initial-sort="<?= esc($sortBy, 'attr') ?>"
    >
      <?php
      $columns = [
        ['key' => 'player',    'label' => 'Player',    'type' => 'string', 'extraClass' => ' nm-classifica__cell--player'],
        ['key' => 'kill',      'label' => 'Kill',      'type' => 'number', 'extraClass' => ''],
        ['key' => 'death',     'label' => 'Death',     'type' => 'number', 'extraClass' => ''],
        ['key' => 'kd',        'label' => 'K/D',       'type' => 'number', 'extraClass' => ''],
        ['key' => 'score',     'label' => 'Score',     'type' => 'number', 'extraClass' => ''],
        ['key' => 'meleKill',  'label' => 'Mele Kill', 'type' => 'number', 'extraClass' => ''],
        ['key' => 'avgLife',   'label' => 'Avg. Life', 'type' => 'time',   'extraClass' => ''],
        ['key' => 'streak',    'label' => 'Streak',    'type' => 'number', 'extraClass' => ''],
        ['key' => 'damage',    'label' => 'Damage',    'type' => 'number', 'extraClass' => ''],
        ['key' => 'acc',       'label' => 'Acc.',      'type' => 'number', 'extraClass' => ''],
        ['key' => 'critAcc',   'label' => 'Crit. Acc', 'type' => 'number', 'extraClass' => ''],
        ['key' => 'weapon',    'label' => 'Weapon',    'type' => 'string', 'extraClass' => ''],
        ['key' => 'win',       'label' => 'Win',       'type' => 'number', 'extraClass' => ''],
      ];
      ?>
      <div class="nm-classifica__row nm-classifica__row--head" role="row">
        <div class="nm-classifica__cell" role="columnheader"></div>
        <?php foreach ($columns as $col): ?>
          <?php $isInitial = ($col['key'] === $sortBy); ?>
          <div class="nm-classifica__cell<?= $col['extraClass'] ?>" role="columnheader">
            <button
              type="button"
              class="nm-classifica__sort-btn<?= $isInitial ? ' is-active' : '' ?>"
              data-sort-key="<?= esc($col['key'], 'attr') ?>"
              data-sort-type="<?= esc($col['type'], 'attr') ?>"
              aria-pressed="<?= $isInitial ? 'true' : 'false' ?>"
              title="Ordina per <?= esc($col['label'], 'attr') ?>"
            >
              <span class="nm-classifica__sort-label"><?= esc($col['label']) ?></span>
              <span class="nm-classifica__sort-arrow" aria-hidden="true">↓</span>
            </button>
          </div>
        <?php endforeach ?>
      </div>

      <div class="nm-classifica__body" data-nm-table-body>
        <?php foreach ($items as $index => $item): ?>
          <div
            class="nm-classifica__row <?= $index < $topRows ? 'nm-classifica__row--top' : 'nm-classifica__row--rest' ?>"
            role="row"
            data-player="<?= esc($item['player'], 'attr') ?>"
            data-kill="<?= esc($item['kill'], 'attr') ?>"
            data-death="<?= esc($item['death'], 'attr') ?>"
            data-kd="<?= esc($item['kd'], 'attr') ?>"
            data-score="<?= esc($item['bestScore'], 'attr') ?>"
            data-mele-kill="<?= esc($item['meleKill'], 'attr') ?>"
            data-avg-life="<?= esc($item['avgLife'], 'attr') ?>"
            data-streak="<?= esc($item['streak'], 'attr') ?>"
            data-damage="<?= esc($item['damage'], 'attr') ?>"
            data-acc="<?= esc($item['acc'], 'attr') ?>"
            data-crit-acc="<?= esc($item['critAcc'], 'attr') ?>"
            data-weapon="<?= esc($item['weapon'], 'attr') ?>"
            data-win="<?= esc($item['win'], 'attr') ?>"
          >
            <div class="nm-classifica__cell nm-classifica__cell--rank" role="cell"><?= esc($item['rank']) ?></div>
            <div class="nm-classifica__cell nm-classifica__cell--player" role="cell"><?= esc($item['player']) ?></div>
            <div class="nm-classifica__cell" role="cell"><?= esc($item['kill']) ?></div>
            <div class="nm-classifica__cell" role="cell"><?= esc($item['death']) ?></div>
            <div class="nm-classifica__cell" role="cell"><?= esc($item['kd']) ?></div>
            <div class="nm-classifica__cell" role="cell"><?= esc($item['bestScore']) ?></div>
            <div class="nm-classifica__cell" role="cell"><?= esc($item['meleKill']) ?></div>
            <div class="nm-classifica__cell" role="cell"><?= esc($item['avgLife']) ?></div>
            <div class="nm-classifica__cell" role="cell"><?= esc($item['streak']) ?></div>
            <div class="nm-classifica__cell" role="cell"><?= esc($item['damage']) ?></div>
            <div class="nm-classifica__cell" role="cell"><?= esc($item['acc']) ?></div>
            <div class="nm-classifica__cell" role="cell"><?= esc($item['critAcc']) ?></div>
            <div class="nm-classifica__cell" role="cell"><?= esc($item['weapon']) ?></div>
            <div class="nm-classifica__cell" role="cell"><?= esc($item['win']) ?></div>
          </div>
        <?php endforeach ?>
      </div>
    </div>
  </div>
</div>
<script>
(() => {
  const parseValue = (raw, type, key) => {
    const str = (raw || '').trim();
    if (type === 'string') return str.toLowerCase();
    if (type === 'time') {
      const m = str.match(/^(\d+):(\d+)$/);
      return m ? parseInt(m[1], 10) * 60 + parseInt(m[2], 10) : 0;
    }
    // Dots are thousands separators in Score/Damage (e.g. 149.600) and decimals in K/D (e.g. 4.14)
    if (key === 'score' || key === 'damage') {
      return parseFloat(str.replace(/[^0-9]/g, '')) || 0;
    }
    return parseFloat(str.replace(/[^0-9.-]/g, '')) || 0;
  };

  document.querySelectorAll('[data-nm-sortable-table]').forEach((table) => {
    if (table.dataset.nmSortBound) return;
    table.dataset.nmSortBound = '1';

    const body = table.querySelector('[data-nm-table-body]');
    const buttons = table.querySelectorAll('.nm-classifica__sort-btn');
    const topRows = parseInt(table.dataset.topRows || '3', 10);
    let currentKey = table.dataset.initialSort || 'kd';
    let currentDir = 'desc';

    const updateSort = (key, type) => {
      if (currentKey === key) {
        currentDir = currentDir === 'desc' ? 'asc' : 'desc';
      } else {
        currentKey = key;
        currentDir = type === 'string' ? 'asc' : 'desc';
      }

      buttons.forEach((btn) => {
        const isActive = btn.dataset.sortKey === currentKey;
        btn.classList.toggle('is-active', isActive);
        btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        const arrow = btn.querySelector('.nm-classifica__sort-arrow');
        if (arrow && isActive) {
          arrow.textContent = currentDir === 'desc' ? '↓' : '↑';
        }
      });

      const rows = Array.from(body.querySelectorAll('.nm-classifica__row'));
      rows.sort((a, b) => {
        const va = parseValue(a.dataset[currentKey], type, currentKey);
        const vb = parseValue(b.dataset[currentKey], type, currentKey);
        if (va === vb) return 0;
        const cmp = type === 'string' ? va.localeCompare(vb) : va - vb;
        return currentDir === 'asc' ? cmp : -cmp;
      });

      rows.forEach((row, idx) => {
        const rankCell = row.querySelector('.nm-classifica__cell--rank');
        if (rankCell) rankCell.textContent = String(idx + 1);
        row.classList.toggle('nm-classifica__row--top', idx < topRows);
        row.classList.toggle('nm-classifica__row--rest', idx >= topRows);
        body.appendChild(row);
      });
    };

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        updateSort(btn.dataset.sortKey, btn.dataset.sortType);
      });
    });
  });
})();
</script>
