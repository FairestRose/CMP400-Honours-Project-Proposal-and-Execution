<?php
session_start();
require_once "includes/connectionString.php";

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

/* Ensure username exists (or fallback for prototype) */
$username = $_SESSION['recovery_username'] ?? null;

if (!$username) {
    header("Location: simulatedRecovery.php");
    exit;
}
$error = $_GET['error'] ?? '';

date_default_timezone_set('Europe/London');
$now = date('Y-m-d H:i:s');

/* Check existing code in DB */
$stmt = mysqli_prepare($conn, "SELECT recovery_code_hash, recovery_code_expiry FROM users1 WHERE username = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $hash, $expiry);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

/* Decide if we reuse or generate */
$generate_new = true;

if ($hash && $expiry && $now <= $expiry && isset($_SESSION['recovery_code'])) {
    $recovery_code = $_SESSION['recovery_code'];
    $expiry_time = $expiry;
    $generate_new = false;
}

if ($generate_new) {
    $recovery_code = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 8);
    $recovery_code_hash = password_hash($recovery_code, PASSWORD_DEFAULT);
    $expiry_time = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    /* Try to store (safe even if user doesn't exist) */
    $stmt = mysqli_prepare($conn, "UPDATE users1 SET recovery_code_hash = ?, recovery_code_expiry = ? WHERE username = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $recovery_code_hash, $expiry_time, $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    $_SESSION['recovery_code'] = $recovery_code;
}

/* Format expiry for display */
$expiry_display = date('H:i', strtotime($expiry_time));
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inclusive Threat Modelling –Enter Recovery Code</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>

<body class="d-flex flex-column min-vh-100">

<a class="skip-link" href="#main-content">Skip to main content</a>

<nav>
  <?php include_once "includes/links.php" ?>
</nav>

<main id="main-content" class="flex-grow-1">
  <div class="recovery-card">

    <!-- Header + Back -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h3 mb-0">Enter Recovery Code</h1>
      <a href="recoveryOptions.php" class="btn btn-outline-secondary">← Back</a>
    </div>

    <p class="form-text mb-2">
      Username: <strong><?php echo htmlspecialchars($username); ?></strong>
    </p>

    <!-- Error -->
    <?php if ($error === 'code'): ?>
      <div class="alert alert-danger" role="alert" id="error-alert" tabindex="-1">
        The code entered is incorrect or expired. Please try again.
      </div>
    <?php endif; ?>

    <!-- Code display -->
    <div class="form-text recovery-code" id="displayCode">
      <?php echo htmlspecialchars($recovery_code); ?>
    </div>

    <!-- Expiry (accessible, non-stressful) -->
    <p class="form-text">
      This code expires at <strong><?php echo htmlspecialchars($expiry_display); ?></strong>.
    </p>

    <!-- Controls -->
    <button type="button" class="btn btn-outline-secondary mb-2" id="toggleCode">
      Hide Code
    </button>

    <button type="button" class="btn btn-outline-secondary mb-3" id="copyCode">
      Copy Code
    </button>

    <!-- Form -->
    <form action="processRecoveryCode.php" method="post" novalidate>
      <label for="recovery_input">Enter code</label>
      <input type="text"
             class="form-control mb-3"
             id="recovery_input"
             name="recovery_code"
             autocomplete="one-time-code"
             required>

      <button type="submit" class="btn btn-primary">Verify code</button>
    </form>

    <!-- Start again -->
    <a href="simulatedRecovery.php?reset=1" class="btn btn-outline-secondary mt-3">
      Start again
    </a>

  </div>
</main>

<footer class="footer text-center py-2 mt-auto">
  <p class="mb-0">© Snow White | BSc (Hons) Ethical Hacking | Abertay University</p>
</footer>

<script>
const codeDisplay = document.getElementById('displayCode');
const toggleBtn = document.getElementById('toggleCode');
const copyBtn = document.getElementById('copyCode');

let codeVisible = true;

toggleBtn.addEventListener('click', () => {
  codeVisible = !codeVisible;
  codeDisplay.textContent = codeVisible
    ? '<?php echo htmlspecialchars($recovery_code); ?>'
    : '••••••••';

  toggleBtn.textContent = codeVisible ? 'Hide Code' : 'Show Code';
});

copyBtn.addEventListener('click', () => {
  navigator.clipboard.writeText('<?php echo htmlspecialchars($recovery_code); ?>')
    .then(() => alert('Code copied to clipboard'))
    .catch(() => alert('Failed to copy'));
});

/* Accessibility: focus error */
const errorAlert = document.getElementById('error-alert');
if (errorAlert) errorAlert.focus();
</script>

<script src="javascript/prefs.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>