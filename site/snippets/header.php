<header class="site-header" data-nm-header>
  <a class="site-logo" href="<?= $site->url() ?>" aria-label="<?= $site->title()->esc() ?> — Homepage">
    <?php if ($logo = $site->logo()->toFile()): ?>
      <span class="site-logo-mask" style="--logo-url: url('<?= $logo->url() ?>')">
        <img src="<?= $logo->url() ?>" alt="<?= $site->title()->esc() ?>">
      </span>
    <?php else: ?>
      <span class="site-logo-fallback"><?= $site->title()->esc() ?></span>
    <?php endif ?>
  </a>

  <button
    type="button"
    class="site-menu-toggle"
    aria-expanded="false"
    aria-controls="site-nav"
    aria-label="Apri menu"
    data-nm-menu-toggle
  >
    <span></span>
    <span></span>
    <span></span>
  </button>

  <?php snippet('menu') ?>
</header>
<script>
(() => {
  const header = document.querySelector('[data-nm-header]');
  const btn = header && header.querySelector('[data-nm-menu-toggle]');
  const nav = header && header.querySelector('#site-nav');
  if (!header || !btn || !nav || btn.dataset.nmBound) return;
  btn.dataset.nmBound = '1';

  const setOpen = (open) => {
    header.classList.toggle('is-menu-open', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    btn.setAttribute('aria-label', open ? 'Chiudi menu' : 'Apri menu');
  };

  btn.addEventListener('click', (e) => {
    e.stopPropagation();
    setOpen(!header.classList.contains('is-menu-open'));
  });

  nav.querySelectorAll('a').forEach((a) => {
    a.addEventListener('click', () => setOpen(false));
  });

  document.addEventListener('click', (e) => {
    if (header.classList.contains('is-menu-open') && !header.contains(e.target)) {
      setOpen(false);
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && header.classList.contains('is-menu-open')) {
      setOpen(false);
    }
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 1024 && header.classList.contains('is-menu-open')) {
      setOpen(false);
    }
  });
})();
</script>
