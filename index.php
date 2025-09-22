<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: protected.php');
    exit;
}
// generate CSRF token for the form
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
$csrf_token = $_SESSION['csrf_token'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login — CAPTCHA demo</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<main class="card">
  <h1>Login</h1>
  <?php if (!empty($_GET['msg'])): ?>
    <div class="info"><?php echo htmlspecialchars($_GET['msg']); ?></div>
  <?php endif; ?>
  <?php if (!empty($_GET['error'])): ?>
    <div class="error"><?php echo htmlspecialchars($_GET['error']); ?></div>
  <?php endif; ?>
  <form action="authenticate.php" method="post" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
    <label>Username
      <input name="username" type="text" required maxlength="100" autofocus>
    </label>
    <label>Password
      <input name="password" type="password" required>
    </label>
    <label>Enter the text shown
      <input name="captcha" type="text" required maxlength="10" placeholder="Type CAPTCHA">
    </label>
    <div class="captcha-row">
      <img id="captcha" src="captcha.php" alt="CAPTCHA image" title="Click image to refresh" onclick="this.src='captcha.php?'+Math.random()">
      <button type="button" class="link" onclick="document.getElementById('captcha').src='captcha.php?'+Math.random()">Refresh</button>
    </div>
    <button class="primary" type="submit">Login</button>
  </form>
  <p class="muted">No account? <a href="register.php">Register here</a></p>
</main>
</body>
</html>
