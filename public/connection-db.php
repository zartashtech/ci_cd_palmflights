<?php
require_once __DIR__ . '/../env-loader.php';
 $server = env('DB_HOST', 'localhost');
 $user = env('DB_USERNAME');
 $pass = env('DB_PASSWORD');
 $db = env('DB_DATABASE', 'fms_db');
$con=mysqli_connect("$server","$user","$pass","$db");
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
?>
