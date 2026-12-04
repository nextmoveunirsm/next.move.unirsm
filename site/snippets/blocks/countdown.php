<?php
$dateSource = $block->dateSource()->or('latest')->value();
$targetTime = trim((string)$block->targetTime()->or('18:00')->value());
$ctaLabel   = $block->ctaLabel()->or('ISCRIVITI AL PROSSIMO DEATHMATCH');
$ctaUrl     = $block->ctaLink()->toUrl() ?: ($site->find('deathmatch')?->url() ?? '');

$rawDate = '';
if ($dateSource === 'custom' && $block->customDate()->isNotEmpty()) {
  $rawDate = trim((string)$block->customDate()->value());
} else {
  // Automatically pick the most recent / upcoming tournament date from Collezioni → Tornei
  $torneiParent = $site->find('tornei');
  if ($torneiParent && $torneiParent->children()->isNotEmpty()) {
    $bestTs = -1;
    foreach ($torneiParent->children() as $t) {
      $d = trim((string)$t->date()->value());
      $ts = 0;
      if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $d, $m)) {
        $ts = (int)sprintf('%04d%02d%02d', $m[3], $m[2], $m[1]);
      }
      if ($ts >= $bestTs) {
        $bestTs = $ts;
        $rawDate = $d;
      }
    }
  }
}

// Convert DD/MM/YYYY + HH:MM into ISO 8601 string for JS
$isoTarget = '';
if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $rawDate, $m)) {
  $hhmm = preg_match('/^\d{1,2}:\d{2}$/', $targetTime) ? $targetTime : '18:00';
  $isoTarget = sprintf('%04d-%02d-%02dT%s:00', $m[3], $m[2], $m[1], $hhmm);
}
?>
<aside class="nm-countdown" data-nm-countdown="<?= esc($isoTarget, 'attr') ?>" aria-label="Countdown prossimo torneo">
  <div class="nm-countdown__timer" data-nm-countdown-display>00:00:00:00</div>
  <?php if ($ctaUrl): ?>
    <a class="nm-countdown__cta" href="<?= esc($ctaUrl, 'attr') ?>">
      <?= $ctaLabel->esc() ?>
    </a>
  <?php else: ?>
    <span class="nm-countdown__cta"><?= $ctaLabel->esc() ?></span>
  <?php endif ?>
</aside>
<script>
(() => {
  const pad = (n) => String(Math.max(0, Math.floor(n))).padStart(2, '0');
  document.querySelectorAll('[data-nm-countdown]').forEach((el) => {
    if (el.dataset.nmBound) return;
    el.dataset.nmBound = '1';
    const display = el.querySelector('[data-nm-countdown-display]');
    const iso = el.dataset.nmCountdown;
    if (!display || !iso) return;
    const targetMs = new Date(iso).getTime();
    if (Number.isNaN(targetMs)) return;

    const tick = () => {
      const diff = Math.max(0, targetMs - Date.now());
      const days = Math.floor(diff / 86400000);
      const hours = Math.floor((diff % 86400000) / 3600000);
      const mins = Math.floor((diff % 3600000) / 60000);
      const secs = Math.floor((diff % 60000) / 1000);
      display.textContent = `${pad(days)}:${pad(hours)}:${pad(mins)}:${pad(secs)}`;
    };

    tick();
    setInterval(tick, 1000);
  });
})();
</script>
