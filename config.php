<?php
declare(strict_types=1);

define('APP_NAME', 'Sistema de Login');
define('DB_PATH',  __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'users.json');

// Session config
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
session_name('app_session');
