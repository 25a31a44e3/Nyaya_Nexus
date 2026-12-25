<?php
declare(strict_types=1);

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'nyaya_nexus');
define('DB_USER', 'root');
define('DB_PASS', ''); // Set your local MySQL password here.
define('BASE_URL', '/NYAYA-NEXUS/public');

define('UPLOAD_DIR', dirname(__DIR__) . '/storage/uploads/');
define('MAX_UPLOAD_BYTES', 5 * 1024 * 1024);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_start();
}
