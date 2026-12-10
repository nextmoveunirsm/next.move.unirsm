<?php
$subtitle = $block->subtitle()->or('RICONOSCIMENTI');
$autoAwards = $block->autoRiconoscimenti()->isNotEmpty()
  ? $block->autoRiconoscimenti()->toBool()
  : ($block->source()->or('collection')->value() !== 'manual');
$excludedSlugs = array_filter(array_map('trim', $block->excludedRiconoscimenti()->split(',')));

$resolveAward = static function ($award): array {
  $nickname = method_exists($award, 'winnerNickname')
    ? $award->winnerNickname()
    : strtoupper((string)$award->title()->value());
  $label = method_exists($award, 'awardLabel')
    ? $award->awardLabel()
    : (string)$award->caption()->or($award->title())->value();

  return [
    'image'   => $award->content()->get('image')->toFile() ?? $award->image(),
    'title'   => $nickname,
    'caption' => $label,
    'slug'    => $award->slug(),
  ];
};

$metricLabels = [
  'kill'     => 'Player con più Kill',
  'death'    => 'Player con più Death',
  'kd'       => 'Player con miglior K/D',
  'score'    => 'Player con Best Score più alto',
  'meleKill' => 'Player con più Mele Kill',
  'avgLife'  => 'Player con Avg. Life più alta',
  'streak'   => 'Player con Streak più alta',
  'damage'   => 'Player con più Damage',
  'acc'      => 'Player con miglior Acc.',
  'critAcc'  => 'Player con miglior Crit. Acc',
  'win'      => 'Player con più Win',
];

$generale = $site->find('giocatori');
$winnerForMetric = static function (string $metric) use ($generale): string {
  if ($generale && method_exists($generale, 'aggregatePlayers')) {
    $rows = $generale->aggregatePlayers($metric);
    if (!empty($rows[0]['player'])) {
      return strtoupper($rows[0]['player']);
    }
  }
  return 'PLAYER';
};

$cards = [];
$includedSlugs = [];

// 1. Explicit boxes from the block structure
foreach ($block->items()->toStructure() as $item) {
  $linkedAward = $item->award()->toPage();
  $metric = trim((string)$item->metric()->value());
  $customImage = $item->image()->toFile();
  $customCaption = trim((string)$item->caption()->value());

  if ($linkedAward) {
    $resolved = $resolveAward($linkedAward);
    $includedSlugs[] = $resolved['slug'];
    if ($metric !== '' && $metric !== 'manual' && isset($metricLabels[$metric])) {
      $cards[] = [
        'image'   => $customImage ?? $resolved['image'],
        'title'   => $winnerForMetric($metric),
        'caption' => $customCaption !== '' ? $customCaption : $metricLabels[$metric],
      ];
    } elseif ($metric === 'manual') {
      $cards[] = [
        'image'   => $customImage ?? $resolved['image'],
        'title'   => (string)$item->title()->or($resolved['title'])->value(),
        'caption' => $customCaption !== '' ? $customCaption : $resolved['caption'],
      ];
    } else {
      $cards[] = [
        'image'   => $customImage ?? $resolved['image'],
        'title'   => $resolved['title'],
        'caption' => $customCaption !== '' ? $customCaption : $resolved['caption'],
      ];
    }
  } elseif ($metric !== 'manual') {
    $effectiveMetric = isset($metricLabels[$metric]) ? $metric : 'kill';
    $cards[] = [
      'image'   => $customImage,
      'title'   => $winnerForMetric($effectiveMetric),
      'caption' => $customCaption !== '' ? $customCaption : $metricLabels[$effectiveMetric],
    ];
  } else {
    $cards[] = [
      'image'   => $customImage,
      'title'   => (string)$item->title()->or('BABA YAGA')->value(),
      'caption' => $customCaption !== '' ? $customCaption : 'Player con più Kill',
    ];
  }
}

// 2. Automatically append any NEW award from Collezioni → Riconoscimenti not already present or excluded
if ($autoAwards) {
  $ricParent = $site->find('riconoscimenti');
  if ($ricParent && $ricParent->children()->isNotEmpty()) {
    foreach ($ricParent->children() as $award) {
      $slug = $award->slug();
      if (in_array($slug, $includedSlugs, true) || in_array($slug, $excludedSlugs, true)) {
        continue;
      }
      $resolved = $resolveAward($award);
      $cards[] = [
        'image'   => $resolved['image'],
        'title'   => $resolved['title'],
        'caption' => $resolved['caption'],
      ];
    }
  }
}
?>
<div class="nm-box-grid">
  <h3 class="nm-subtitle nm-box-grid__subtitle"><?= $subtitle->esc() ?></h3>

  <div class="nm-box-grid__cols">
    <?php foreach ($cards as $card): ?>
      <article class="nm-box-grid__box">
        <div class="nm-box-grid__media">
          <?php if ($card['image']): ?>
            <img src="<?= $card['image']->url() ?>" alt="<?= $card['image']->alt()->or($card['title'])->esc() ?>">
          <?php endif ?>
        </div>

        <div class="nm-box-grid__meta">
          <?php if (!empty($card['title'])): ?>
            <h4 class="nm-box-grid__title"><?= esc($card['title']) ?></h4>
          <?php endif ?>
          <?php if (!empty($card['caption'])): ?>
            <p class="nm-box-grid__caption"><?= esc($card['caption']) ?></p>
          <?php endif ?>
        </div>
      </article>
    <?php endforeach ?>
  </div>
</div>
