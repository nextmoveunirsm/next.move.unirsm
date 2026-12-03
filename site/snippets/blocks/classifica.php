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
    <div class="nm-classifica__table" role="table" aria-label="<?= $subtitle->or('Classifica')->esc() ?>">
      <div class="nm-classifica__row nm-classifica__row--head" role="row">
        <div class="nm-classifica__cell" role="columnheader"></div>
        <div class="nm-classifica__cell nm-classifica__cell--player" role="columnheader">Player</div>
        <div class="nm-classifica__cell" role="columnheader">Kill</div>
        <div class="nm-classifica__cell" role="columnheader">Death</div>
        <div class="nm-classifica__cell" role="columnheader">K/D</div>
        <div class="nm-classifica__cell" role="columnheader">Score</div>
        <div class="nm-classifica__cell" role="columnheader">Mele Kill</div>
        <div class="nm-classifica__cell" role="columnheader">Avg. Life</div>
        <div class="nm-classifica__cell" role="columnheader">Streak</div>
        <div class="nm-classifica__cell" role="columnheader">Damage</div>
        <div class="nm-classifica__cell" role="columnheader">Acc.</div>
        <div class="nm-classifica__cell" role="columnheader">Crit. Acc</div>
        <div class="nm-classifica__cell" role="columnheader">Weapon</div>
        <div class="nm-classifica__cell" role="columnheader">Win</div>
      </div>

      <?php foreach ($items as $index => $item): ?>
        <div
          class="nm-classifica__row <?= $index < $topRows ? 'nm-classifica__row--top' : 'nm-classifica__row--rest' ?>"
          role="row"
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
