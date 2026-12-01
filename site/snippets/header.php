<header class="site-header">
  <a class="site-logo" href="<?= $site->url() ?>" aria-label="<?= $site->title()->esc() ?> — Homepage">
    <?php if ($logo = $site->logo()->toFile()): ?>
      <span class="site-logo-mask" style="--logo-url: url('<?= $logo->url() ?>')">
        <img src="<?= $logo->url() ?>" alt="<?= $site->title()->esc() ?>">
      </span>
    <?php else: ?>
      <span class="site-logo-fallback"><?= $site->title()->esc() ?></span>
    <?php endif ?>
  </a>

  <?php snippet('menu') ?>
</header>
