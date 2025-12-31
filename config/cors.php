<?php

return [
  'paths' => ['api/*', 'sanctum/csrf-cookie'],
  'allowed_methods' => ['*'],
  'allowed_origins' => ['http://20.151.98.64:4000'],
  'allowed_headers' => ['*'],
  'supports_credentials' => true,
];