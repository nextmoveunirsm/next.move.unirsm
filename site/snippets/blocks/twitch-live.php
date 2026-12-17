<?php
$rawChannel = trim((string)$block->channel()->value());
$channel = '';
if ($rawChannel !== '') {
  if (preg_match('~twitch\.tv/([A-Za-z0-9_]+)~i', $rawChannel, $m)) {
    $channel = $m[1];
  } else {
    $channel = preg_replace('/[^A-Za-z0-9_]/', '', ltrim($rawChannel, '@/'));
  }
}

$rawHost = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? 'localhost';
$firstHost = trim(explode(',', $rawHost)[0]);
$parent = preg_replace('/:\d+$/', '', $firstHost) ?: 'localhost';
?>
<div class="nm-twitch-live">
  <div class="nm-twitch-live__frame">
    <?php if ($channel !== ''): ?>
      <iframe
        src="<?= esc('https://player.twitch.tv/?channel=' . rawurlencode($channel) . '&parent=' . rawurlencode($parent) . '&autoplay=true&muted=false', 'attr') ?>"
        title="Live Twitch <?= esc($channel, 'attr') ?>"
        allow="autoplay; fullscreen; picture-in-picture"
        allowfullscreen
        loading="lazy"
      ></iframe>
    <?php endif ?>
  </div>
</div>
