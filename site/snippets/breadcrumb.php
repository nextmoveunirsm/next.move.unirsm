<?php
if ($page->isHomePage()) {
  return;
}

$slug = $page->slug();
$trail = [
  ['label' => 'HOME', 'url' => $site->url()],
];

$rismaUrl    = $site->find('risma')?->url();
$eventiUrl   = $site->find('eventi-risma')?->url();
$bookshopUrl = $site->find('bookshop-risma')?->url();
$negozioUrl  = $site->find('negozio-risma')?->url();
$torneiUrl   = $site->find('tornei-passati')?->url();

switch ($slug) {
  case 'deathmatch-passato':
    if ($torneiUrl) {
      $trail[] = ['label' => 'TORNEI PASSATI', 'url' => $torneiUrl];
    }
    $currentLabel = 'DEATHMATCH PASSATO';
    break;

  case 'eventi-risma':
    if ($rismaUrl) {
      $trail[] = ['label' => 'RISMA', 'url' => $rismaUrl];
    }
    $currentLabel = 'EVENTI';
    break;

  case 'pagina-singolo-evento':
    if ($rismaUrl) {
      $trail[] = ['label' => 'RISMA', 'url' => $rismaUrl];
    }
    if ($eventiUrl) {
      $trail[] = ['label' => 'EVENTI', 'url' => $eventiUrl];
    }
    $currentLabel = 'TITOLO EVENTO';
    break;

  case 'bookshop-risma':
    if ($rismaUrl) {
      $trail[] = ['label' => 'RISMA', 'url' => $rismaUrl];
    }
    $currentLabel = 'BOOKSHOP';
    break;

  case 'pagina-singolo-libro':
    if ($rismaUrl) {
      $trail[] = ['label' => 'RISMA', 'url' => $rismaUrl];
    }
    if ($bookshopUrl) {
      $trail[] = ['label' => 'BOOKSHOP', 'url' => $bookshopUrl];
    }
    $currentLabel = 'LIBRO';
    break;

  case 'negozio-risma':
    if ($rismaUrl) {
      $trail[] = ['label' => 'RISMA', 'url' => $rismaUrl];
    }
    $currentLabel = 'NEGOZIO';
    break;

  case 'pagina-singolo-oggetto':
    if ($rismaUrl) {
      $trail[] = ['label' => 'RISMA', 'url' => $rismaUrl];
    }
    if ($negozioUrl) {
      $trail[] = ['label' => 'NEGOZIO', 'url' => $negozioUrl];
    }
    $currentLabel = 'OGGETTO';
    break;

  default:
    foreach ($page->parents()->flip() as $parent) {
      $trail[] = ['label' => $parent->title()->value(), 'url' => $parent->url()];
    }
    $currentLabel = $page->title()->value();
    break;
}
?>
<div class="nm-page-breadcrumb">
  <div class="nm-purple-gradient-strip" aria-hidden="true"></div>
  <nav class="nm-breadcrumb" aria-label="Percorso di navigazione">
    <?php foreach ($trail as $step): ?>
      <a class="nm-breadcrumb__back" href="<?= esc($step['url'], 'attr') ?>">
        <?= esc($step['label']) ?>
      </a>
      <span class="nm-breadcrumb__arrow" aria-hidden="true">→</span>
    <?php endforeach ?>
    <span class="nm-breadcrumb__current" aria-current="page">
      <?= esc($currentLabel) ?>
    </span>
  </nav>
</div>
