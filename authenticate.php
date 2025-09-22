<?php
session_start();
require_once 'db.php';
// Simple login throttling (per-session)
if (empty($_SESSION['attempts'])) {
    $_SESSION['attempts'] = 0;
    $_SESSION['first_attempt_time'] = time();
}
// block if more than 8 attempts inside 10 minutes
if ($_SESSION['attempts'] > 8 && (time() - $_SESSION['first_attempt_time']) < 600) {
    header('Location: index.php?error=' . urlencode('Too many attempts. Try again later.'));
    exit;
} elseif ((time() - $_SESSION['first_attempt_time']) >= 600) {
    // reset after 10 minutes
    $_SESSION['attempts'] = 0;
    $_SESSION['first_attempt_time'] = time();
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
// CSRF
if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    header('Location: index.php?error=' . urlencode('Invalid CSRF token'));
    exit;
}
// CAPTCHA check
$posted = trim($_POST['captcha'] ?? '');
if (empty($_SESSION['captcha_text']) || strcasecmp($posted, $_SESSION['captcha_text']) !== 0) {
    $_SESSION['attempts']++;
    header('Location: index.php?error=' . urlencode('Incorrect CAPTCHA'));
    exit;
}
// clear captcha once checked
unset($_SESSION['captcha_text']);
// credentials
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
if ($username === '' || $password === '') {
    header('Location: index.php?error=' . urlencode('Please provide username and password'));
    exit;
}
$stmt = $mysqli->prepare('SELECT id, password_hash FROM users WHERE username = ? LIMIT 1');
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    $_SESSION['attempts']++;
    header('Location: index.php?error=' . urlencode('Invalid username or password'));
    exit;
}
$stmt->bind_result($id, $hash);
$stmt->fetch();
if (password_verify($password, $hash)) {
    // login success
    session_regenerate_id(true);
    $_SESSION['user'] = $username;
    // reset attempts on success
    $_SESSION['attempts'] = 0;
    header('Location: protected.php');
    exit;
} else {
    $_SESSION['attempts']++;
    header('Location: index.php?error=' . urlencode('Invalid username or password'));
    exit;
}
