<?php

define('APP_SECRET', getenv('APP_SECRET') ?: 'hugo-secret-key-2026');

define('APP_URL', getenv('APP_URL') ?: 'http://localhost/hugo/01');

define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.gmail.com');

define('SMTP_PORT', (int) (getenv('SMTP_PORT') ?: 587));

define('SMTP_USER', getenv('SMTP_USER') ?: 'masterpunker74@gmail.com');

define('SMTP_PASS', getenv('SMTP_PASS') ?: 'rhmo ivqo ywgx gmhv');

define('SMTP_FROM', getenv('SMTP_FROM') ?: '');

define('SMTP_FROM_NAME', getenv('SMTP_FROM_NAME') ?: 'Ordos ocult');

// Configuração pronta para o Gmail usado no sistema de recuperação.
// Se o envio continuar falhando, verifique se a senha de aplicativo está correta.