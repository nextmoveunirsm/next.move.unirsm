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

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$parent = preg_replace('/:\d+$/', '', $host) ?: 'localhost';
?>
<div class="nm-twitch-live">
  <div class="nm-twitch-live__frame">
    <?php if ($channel !== ''): ?>
      <iframe
        src="<?= esc('https://player.twitch.tv/?channel=' . rawurlencode($channel) . '&parent=' . rawurlencode($parent) . '&muted=false', 'attr') ?>"
        title="Live Twitch <?= esc($channel, 'attr') ?>"
        allowfullscreen
        loading="lazy"
      ></iframe>
    <?php endif ?>
  </div>
</div>
