<header class="site-header">
  <a class="site-logo" href="<?= $site->url() ?>">
    <?php if ($logo = $site->logo()->toFile()): ?>
      <img src="<?= $logo->url() ?>" alt="<?= $site->title()->esc() ?>">
    <?php else: ?>
      <?= $site->title()->esc() ?>
    <?php endif ?>
  </a>

  <?php snippet('menu') ?>
</header>
