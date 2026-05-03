<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

/* Handle "Start again" reset */
if (isset($_GET['reset'])) {
    unset($_SESSION['recovery_code']);
    unset($_SESSION['recovery_username']);
    unset($_SESSION['recovery_verified']);
    unset($_SESSION['recovery_step_token']);
}

$error = $_GET["error"] ?? "";
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inclusive Threat Modelling – Account Recovery</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
      rel="stylesheet" crossorigin="anonymous">
<link rel="stylesheet" href="css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<a class="skip-link" href="#main-content">Skip to main content</a>
<nav><?php include_once "includes/links.php" ?></nav>

<main id="main-content" class="flex-grow-1">
<div class="container py-4">
  <h1 class="h3 mb-3">Account Recovery</h1>
  <p class="text-muted">Enter your username to view recovery options.</p>

  <?php if ($error === "invalid_username"): ?>
    <div class="alert alert-danger" role="alert">Please enter a valid username (3–30 characters).</div>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-body">
      <form action="processRecoveryStart.php" method="post" novalidate>
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" id="username" name="username"
                 minlength="3" maxlength="30" required autocomplete="username">
          <div class="form-text">Use your test account username (no personal data needed).</div>
        </div>
        <button type="submit" class="btn btn-primary">Continue</button>
      </form>
      <p class="small text-muted mt-3 mb-0">
        Privacy note: the system behaves the same whether or not the account exists.
      </p>
    </div>
  </div>
</div>
</main>

<footer class="footer text-center py-2 mt-auto">
<p class="mb-0">© Snow White | BSc (Hons) Ethical Hacking | Abertay University</p>
</footer>
</body>
</html>