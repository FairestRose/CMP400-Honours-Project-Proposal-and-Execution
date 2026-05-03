<?php
session_start();
require_once __DIR__ . "/includes/connectionString.php";

// Safe Guard: If connection fails, stop and show error (instead of blank page or later errors)
if (!$conn) {
    die("Database connection failed");
}

if (!empty($_SESSION["logged_out"])) {
    unset($_SESSION["logged_out"]);
    // stop auto-login logic but STILL show page
}


if (isset($_SESSION["user_id"]) && !isset($_GET['force'])) {
    header("Location: account.php");
    exit;
}

// Check cookies for "remember me" token
if (!isset($_COOKIE["remember_device"]) || isset($_GET['force'])) {
    goto render_page;
}
$token = $_COOKIE["remember_device"];
$token_hash = hash('sha256', $token);
$now = date('Y-m-d H:i:s');

$stmt = mysqli_prepare(
    $conn,
    "SELECT user_id FROM remember_tokens 
     WHERE token_hash = ? 
     AND expires_at > ? 
     LIMIT 1"
);

if (!$stmt) {
    goto render_page;
}

mysqli_stmt_bind_param($stmt, "ss", $token_hash, $now);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$device = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($device) {

    $_SESSION["user_id"] = $device["user_id"];

    $username = null;

    $stmt2 = mysqli_prepare(
        $conn,
        "SELECT username FROM users1 WHERE id = ? LIMIT 1"
    );

    if ($stmt2) {
        mysqli_stmt_bind_param($stmt2, "i", $device["user_id"]);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_bind_result($stmt2, $username);
        mysqli_stmt_fetch($stmt2);
        mysqli_stmt_close($stmt2);
    }

    $_SESSION["username"] = $username;

    header("Location: account.php?status=auto_login");
    exit;
}

render_page:
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inclusive Threat Modelling –Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
        rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css">
</head>

<body class="d-flex flex-column min-vh-100">
  <div id="top"></div>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <nav>
    <?php include_once "includes/links.php" ?>
  </nav>

  <main id="main-content" class="flex-grow-1">
    <div class="container py-4">

      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1 class="h3 mb-0">Login</h1>
        <a href="javascript:history.back()" class="btn btn-secondary">← Back</a>
      </div>

      <p class="text-muted">Log in to access the prototype. Use the passphrase provided.</p>

      <?php
        $error  = $_GET["error"] ?? "";
        $status = $_GET["status"] ?? "";
        $prefill_username = htmlspecialchars($_GET["u"] ?? "");
        $has_error = ($error === "invalid" || $error === "login_required");
      ?>

      <?php if ($error === "login_required"): ?>
        <div class="alert alert-warning" role="alert" id="form-alert" tabindex="-1">
          Please log in to continue.
        </div>
      <?php elseif ($error === "invalid"): ?>
        <div class="alert alert-danger" role="alert" id="form-alert" tabindex="-1">
          Login failed. Please check your username and password.
        </div>
      <?php elseif ($status === "logged_out"): ?>
        <div class="alert alert-success" role="status">
          You have been logged out.
        </div>
      <?php elseif ($status === "recovered"): ?>
        <div class="alert alert-success" role="status" id="form-alert" tabindex="-1">
          Your passphrase has been reset successfully. You can now log in.
        </div>
      <?php endif; ?>

      <div class="card shadow-sm">
        <div class="card-body">
          <div class="card shadow-sm mb-3">
  <div class="card-body">

    <h2 class="h5">Passkey login</h2>

    <button type="button" class="btn btn-primary w-100" id="loginPasskey">
      Login with passkey (Face ID / Windows Hello)
    </button>

    <p id="loginStatus" class="small text-muted mt-2"></p>

  </div>
</div>
          <form action="processLogin.php" method="post" novalidate aria-describedby="loginHelp">
            <p id="loginHelp" class="visually-hidden">Enter your username and passphrase to sign in.</p>

            <!-- Username -->
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input
                type="text"
                class="form-control <?php echo ($has_error ? 'is-invalid' : ''); ?>"
                id="username"
                name="username"
                autocomplete="username"
                required
                value="<?php echo $prefill_username; ?>"
              >
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label for="password" class="form-label">Passphrase</label>
              <div class="input-group">
                <input
                  type="password"
                  class="form-control <?php echo ($has_error ? 'is-invalid' : ''); ?>"
                  id="password"
                  name="password"
                  autocomplete="current-password"
                  required
                >
                <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Show passphrase">
                  Show
                </button>
              </div>
              <!-- Strength indicator -->
              <div id="passphraseStrength" class="form-text mt-1">Length: 0 characters</div>
            </div>

            <!-- Remember device -->
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" value="1" id="remember_device" name="remember_device">
              <label class="form-check-label" for="remember_device">
                Remember this device
              </label>
              <div class="form-text">
                Stay logged in on this device for 30 days.
              </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-primary">Log in</button>
              <a class="btn btn-outline-secondary" href="simulatedRecovery.php">Forgot password?</a>
            </div>
          </form>
        </div>
      </div>

      <div class="mt-4">
        <a href="#top" class="btn btn-outline-secondary">↑ Return to top</a>
      </div>

    </div>
  </main>

  <footer class="footer text-center py-2 mt-auto">
    <p class="mb-0">© Snow White | BSc (Hons) Ethical Hacking | Abertay University</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

  <!-- Accessibility + focus -->
  <script>
    const saved = JSON.parse(localStorage.getItem('hp_prefs') || '{}');
    if (saved.textSize) document.documentElement.style.fontSize = saved.textSize + '%';
    if (saved.reducedMotion) document.body.classList.add('reduced-motion');
    if (saved.highContrast) document.body.classList.add('high-contrast');

    const alertBox = document.getElementById('form-alert');
    if (alertBox) alertBox.focus();
  </script>

  <!-- Show/hide password toggle + strength -->
  <script>
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const strengthText = document.getElementById('passphraseStrength');

    // Toggle show/hide
    if (toggleBtn && passwordInput) {
      toggleBtn.addEventListener('click', () => {
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
        toggleBtn.textContent = type === 'password' ? 'Show' : 'Hide';
        toggleBtn.setAttribute('aria-label', type === 'password' ? 'Show passphrase' : 'Hide passphrase');
      });
    }

    // Strength indicator
    if (passwordInput && strengthText) {
      passwordInput.addEventListener('input', () => {
        const length = passwordInput.value.length;
        let msg = `Length: ${length} character${length !== 1 ? 's' : ''}`;
        if (length >= 16) msg += " (strong 👍)";
        else if (length >= 12) msg += " (good)";
        else if (length > 0) msg += " (too short)";

        strengthText.textContent = msg;

        // Optional: color feedback
        if (length < 12) {
          strengthText.classList.add('text-danger');
          strengthText.classList.remove('text-success');
        } else {
          strengthText.classList.remove('text-danger');
          strengthText.classList.add('text-success');
        }
      });
    }
  </script>

<script>
const btn = document.getElementById("loginPasskey");
const status = document.getElementById("loginStatus");

// 1. HELPER: Safely converts Base64URL (or PHP Binary wrappers)
const base64UrlToUint8Array = (base64url) => {
    let base64 = String(base64url);
    if (base64.startsWith("=?BINARY?B?") && base64.endsWith("?=")) {
        base64 = base64.substring(11, base64.length - 2);
    }
    base64 = base64.replace(/-/g, '+').replace(/_/g, '/');
    base64 = base64.replace(/[^A-Za-z0-9\+\/]/g, '');
    while (base64.length % 4 !== 0) { base64 += '='; }
    const rawData = window.atob(base64);
    const outputArray = new Uint8Array(rawData.length);
    for (let i = 0; i < rawData.length; ++i) { outputArray[i] = rawData.charCodeAt(i); }
    return outputArray;
};

// 2. HELPER: Converts ArrayBuffer to Base64URL
const bufferToBase64Url = (buffer) => {
    return btoa(String.fromCharCode(...new Uint8Array(buffer)))
        .replace(/\+/g, '-').replace(/\//g, '_').replace(/=/g, '');
};

btn.addEventListener("click", async () => {
  try {
    status.textContent = "Starting passkey login...";

    // A. Ask server for challenge
    const res = await fetch("loginChallenge.php");
    const rawText = await res.text();
    const serverResponse = JSON.parse(rawText);
    
    // Auto-detect layout
    const publicKeyOptions = serverResponse.publicKey ? serverResponse.publicKey : serverResponse;

    // Safely decode challenge
    publicKeyOptions.challenge = base64UrlToUint8Array(publicKeyOptions.challenge);

    // Prompt the user for their passkey!
    const assertion = await navigator.credentials.get({ publicKey: publicKeyOptions });

    // Package the proof for the server (INCLUDING credentialId!)
    const payload = {
      credentialId: assertion.id, // VITAL FIX
      clientDataJSON: bufferToBase64Url(assertion.response.clientDataJSON),
      authenticatorData: bufferToBase64Url(assertion.response.authenticatorData),
      signature: bufferToBase64Url(assertion.response.signature)
    };

    // Verify with the database
    const verify = await fetch("verifyLogin.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload)
    });

    const result = await verify.json();

    if (result.success) {
      status.textContent = "Login successful ✔️";
      window.location.href = "account.php";
    } else {
      status.textContent = "Passkey not recognised: " + result.error;
    }

  } catch (err) {
    console.error(err);
    status.textContent = "Login failed or cancelled";
  }
});
</script>

</body>
</html>