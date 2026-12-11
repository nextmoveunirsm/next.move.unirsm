<?php

$isProxy = !empty($_SERVER['HTTP_X_FORWARDED_HOST'])
  || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
  || getenv('CODESPACES') === 'true';

$config = [
  'panel' => [
    'install' => true,
  ],
];

if ($isProxy) {
  $config['url'] = '/';
}

return $config;
