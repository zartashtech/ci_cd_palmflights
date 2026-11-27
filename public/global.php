<?php
require_once __DIR__ . '/../env-loader.php';
// Global DB configuration (cluster - local fms_db)
 $server = env('DB_HOST', 'localhost');
 $user = env('DB_USERNAME');
 $pass = env('DB_PASSWORD');
 $db = env('DB_DATABASE', 'fms_db');
?>
