<?php
// Edit these database settings to match your MySQL/MariaDB instance.
// For production, do NOT use the 'root' user; create a dedicated DB user as shown in the README.
$db_host = '127.0.0.1';
$db_user = 'lcuser';
$db_pass = 'lcpass';
$db_name = 'login_captcha';
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_error) {
    die('DB connection error: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
