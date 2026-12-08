<?php
$subtitle = $block->subtitle()->or('TABELLA MATCH');
$autoTheme = $block->autoTheme()->isNotEmpty() ? $block->autoTheme()->toBool() : true;
$items = $block->items()->toStructure();

$cards = [];
if ($items->isNotEmpty()) {
  foreach ($items as $item) {
    $cards[] = [
      'date'    => $item->date()->or('17/12')->value(),
      'heading' => $item->heading()->value(),
      'text'    => $item->text(),
      'theme'   => $item->theme()->or('gray')->value(),
      'image'   => $item->image()->toFile(),
    ];
  }
} else {
  for ($i = 0; $i < 4; $i++) {
    $cards[] = [
      'date'    => '17/12',
      'heading' => '',
      'text'    => null,
      'theme'   => 'gray',
      'image'   => null,
    ];
  }
}

if ($autoTheme && !empty($cards)) {
  $today = (new DateTimeImmutable('today'));
  $currYear = (int)$today->format('Y');
  $currMonth = (int)$today->format('n');
  $todayStr = $today->format('Y-m-d');

  // Pass 1: assign gray (past), purple (today), green (future)
  $computed = [];
  $hasTodayPurple = false;

  foreach ($cards as $idx => $card) {
    $raw = trim((string)$card['date']);
    $cardDate = null;

    if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $raw, $m)) {
      $cardDate = DateTimeImmutable::createFromFormat('!Y-n-j', sprintf('%d-%d-%d', (int)$m[3], (int)$m[2], (int)$m[1]));
    } elseif (preg_match('/^(\d{1,2})\/(\d{1,2})$/', $raw, $m)) {
      $day = (int)$m[1];
      $month = (int)$m[2];
      $year = $currYear;
      if ($month < $currMonth - 4) {
        $year = $currYear + 1;
      } elseif ($month > $currMonth + 6) {
        $year = $currYear - 1;
      }
      $cardDate = DateTimeImmutable::createFromFormat('!Y-n-j', sprintf('%d-%d-%d', $year, $month, $day));
    }

    if ($cardDate instanceof DateTimeImmutable) {
      $dStr = $cardDate->format('Y-m-d');
      if ($dStr < $todayStr) {
        $computed[$idx] = 'gray';
      } elseif ($dStr === $todayStr) {
        $computed[$idx] = 'purple';
        $hasTodayPurple = true;
      } else {
        $computed[$idx] = 'green';
      }
    } else {
      $computed[$idx] = $card['theme'];
    }
  }

  // Pass 2: if a card sits between a gray (left) and a green (right), make it purple
  if (!$hasTodayPurple) {
    $count = count($computed);
    for ($i = 1; $i < $count - 1; $i++) {
      if ($computed[$i - 1] === 'gray' && $computed[$i + 1] === 'green') {
        $computed[$i] = 'purple';
        break;
      }
    }
  }

  foreach ($cards as $idx => &$card) {
    $card['theme'] = $computed[$idx];
  }
  unset($card);
}
?>
<div class="nm-match-grid">
  <h3 class="nm-subtitle nm-match-grid__subtitle"><?= $subtitle->esc() ?></h3>

  <div class="nm-match-grid__cols">
    <?php foreach ($cards as $card): ?>
      <div class="nm-match-grid__item nm-match-grid__item--<?= esc($card['theme'], 'attr') ?>">
        <div class="nm-match-grid__date"><?= esc($card['date']) ?></div>
        <div class="nm-match-grid__box">
          <?php if ($card['image']): ?>
            <img class="nm-match-grid__img" src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['heading'] ?: $card['date'])->esc() ?>">
          <?php endif ?>

          <?php if (!empty($card['heading']) || ($card['text'] && $card['text']->isNotEmpty())): ?>
            <div class="nm-match-grid__box-content">
              <?php if (!empty($card['heading'])): ?>
                <h4 class="nm-match-grid__heading"><?= esc($card['heading']) ?></h4>
              <?php endif ?>
              <?php if ($card['text'] && $card['text']->isNotEmpty()): ?>
                <div class="nm-match-grid__text"><?= $card['text']->kt() ?></div>
              <?php endif ?>
            </div>
          <?php endif ?>
        </div>
      </div>
    <?php endforeach ?>
  </div>
</div>
