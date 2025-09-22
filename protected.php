<?php
session_start();
if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Protected — CAPTCHA demo</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<main class="card">
  <h1>Welcome</h1>
  <p>You're logged in as <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong>.</p>
  <p><a href="logout.php">Log out</a></p>
</main>
</body>
</html>
