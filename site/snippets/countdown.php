<?php
$enabled = $site->countdownEnabled()->isNotEmpty()
  ? $site->countdownEnabled()->toBool()
  : false;

if (!$enabled) {
  return;
}

$selectedPages = $site->countdownPages()->toPages();
if (!$selectedPages->has($page)) {
  return;
}

$dateSource = $site->countdownDateSource()->or('latest')->value();
$targetTime = trim((string)$site->countdownTime()->or('18:00')->value());
$ctaLabel   = $site->countdownCtaLabel()->or('ISCRIVITI AL PROSSIMO DEATHMATCH');
$ctaUrl     = $site->countdownCtaLink()->toUrl() ?: ($site->find('deathmatch')?->url() ?? '');

$rawDate = '';
if ($dateSource === 'custom' && $site->countdownCustomDate()->isNotEmpty()) {
  $rawDate = trim((string)$site->countdownCustomDate()->value());
} else {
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

    // Draggable widget clamped within page margins and below fixed header
    let isDragging = false;
    let startX = 0;
    let startY = 0;
    let originLeft = 0;
    let originTop = 0;

    const getBounds = () => {
      const vw = document.documentElement.clientWidth;
      const vh = document.documentElement.clientHeight;
      const margin = window.innerWidth * 0.02604;
      const headerEl = document.querySelector('.site-header');
      const headerH = headerEl ? headerEl.getBoundingClientRect().height : 74;
      const rect = el.getBoundingClientRect();
      return {
        minLeft: margin,
        maxLeft: Math.max(margin, vw - margin - rect.width),
        minTop: headerH + margin,
        maxTop: Math.max(headerH + margin, vh - margin - rect.height),
      };
    };

    const clampAndPlace = (left, top) => {
      const b = getBounds();
      const clampedLeft = Math.min(Math.max(left, b.minLeft), b.maxLeft);
      const clampedTop = Math.min(Math.max(top, b.minTop), b.maxTop);
      el.style.left = `${clampedLeft}px`;
      el.style.top = `${clampedTop}px`;
      el.style.right = 'auto';
    };

    el.addEventListener('pointerdown', (e) => {
      if (e.target.closest('a')) return;
      isDragging = true;
      const rect = el.getBoundingClientRect();
      startX = e.clientX;
      startY = e.clientY;
      originLeft = rect.left;
      originTop = rect.top;
      el.classList.add('is-dragging');
      el.setPointerCapture(e.pointerId);
    });

    el.addEventListener('pointermove', (e) => {
      if (!isDragging) return;
      clampAndPlace(originLeft + (e.clientX - startX), originTop + (e.clientY - startY));
    });

    const endDrag = (e) => {
      if (!isDragging) return;
      isDragging = false;
      el.classList.remove('is-dragging');
      if (el.hasPointerCapture(e.pointerId)) {
        el.releasePointerCapture(e.pointerId);
      }
    };

    el.addEventListener('pointerup', endDrag);
    el.addEventListener('pointercancel', endDrag);

    window.addEventListener('resize', () => {
      if (el.style.left) {
        const rect = el.getBoundingClientRect();
        clampAndPlace(rect.left, rect.top);
      }
    });
  });
})();
</script>
