<?php

$forwardedHost = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? '';
$host = $forwardedHost !== '' ? $forwardedHost : ($_SERVER['HTTP_HOST'] ?? '');
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
  || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
  || str_contains($host, 'app.github.dev');

$config = [
  'panel' => [
    'install' => true,
  ],
];

if ($isHttps && $host !== '') {
  $config['url'] = 'https://' . $host;
}

return $config;
