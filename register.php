<?php
session_start();
require_once 'db.php';
// Make sure a CSRF token exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic CSRF check
    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Invalid CSRF token';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if (strlen($username) < 3 || strlen($password) < 6) {
            $error = 'Username must be ≥3 chars and password ≥6 chars.';
        } else {
            // check if user exists
            $stmt = $mysqli->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $error = 'Username already taken';
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $mysqli->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
                $ins->bind_param('ss', $username, $password_hash);
                if ($ins->execute()) {
                    header('Location: index.php?msg=' . urlencode('Registration successful. You may now log in.'));
                    exit;
                } else {
                    $error = 'Database error: failed to create user';
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register — CAPTCHA demo</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<main class="card">
  <h1>Create account</h1>
  <?php if ($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <form method="post" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
    <label>Choose username
      <input name="username" required maxlength="100">
    </label>
    <label>Choose password
      <input name="password" type="password" required>
    </label>
    <button class="primary" type="submit">Register</button>
  </form>
  <p class="muted"><a href="index.php">Back to login</a></p>
</main>
</body>
</html>
