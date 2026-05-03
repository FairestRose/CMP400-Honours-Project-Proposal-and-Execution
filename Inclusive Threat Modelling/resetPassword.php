<?php
// resetPassword.php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

// Ensure user is verified for recovery
if (!isset($_SESSION["recovery_username"]) || empty($_SESSION["recovery_verified"])) {
    header("Location: simulatedRecovery.php");
    exit;
}

// Generate CSRF token for form submission
$csrf = bin2hex(random_bytes(16));
$_SESSION["csrf_reset"] = $csrf;

// Get error code from query string (if any)
$error = $_GET["error"] ?? "";
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inclusive Threat Modelling –Reset Passphrase</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9"
      crossorigin="anonymous">
<link rel="stylesheet" href="css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<a class="skip-link" href="#main-content">Skip to main content</a>

<nav>
    <?php include_once "includes/links.php" ?>
</nav>

<main id="main-content" class="flex-grow-1">
<div class="container py-4">

       <p class="text-muted mb-4">
        Choose a long, memorable passphrase. This is a prototype — do not use a real password.
    </p>

    <!-- Display errors -->
    <?php if ($error === "weak"): ?>
        <div class="alert alert-danger" role="alert" tabindex="-1" id="form-alert">
            Passphrase must be at least 12 characters.
        </div>
    <?php elseif ($error === "mismatch"): ?>
        <div class="alert alert-danger" role="alert" tabindex="-1" id="form-alert">
            Passphrases did not match. Please try again.
        </div>
    <?php endif; ?>

    <!-- Reset form -->
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="processResetPassword.php" method="post" novalidate>
                <!-- CSRF token -->
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">

                <!-- New passphrase -->
                <div class="mb-3">
                    <label for="password" class="form-label">New passphrase</label>
                    <div class="input-group">
                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password"
                               autocomplete="new-password"
                               minlength="12"
                               required
                               aria-describedby="resetHelp resetStrength">
                        <button type="button"
                                class="btn btn-outline-secondary"
                                id="toggleResetPassword"
                                aria-label="Show passphrase">
                            Show
                        </button>
                    </div>
                    <div id="resetHelp" class="form-text">
                        Use a long, memorable phrase (e.g., 3–5 random words). Spaces are allowed.
                    </div>
                    <div id="resetStrength" class="form-text">
                        Length: 0 characters
                    </div>
                </div>

                <!-- Confirm passphrase -->
<div class="mb-3">
    <label for="confirm" class="form-label">Confirm passphrase</label>
    <div class="input-group">
        <input type="password"
               class="form-control"
               id="confirm"
               name="confirm"
               minlength="12"
               required>
        <button type="button"
                class="btn btn-outline-secondary"
                id="toggleConfirmPassword"
                aria-label="Show passphrase">
            Show
        </button>
    </div>
</div>

                <button type="submit" class="btn btn-primary">Reset passphrase</button>
            </form>
        </div>
    </div>

</div>
</main>

<footer class="footer text-center py-2 mt-auto">
    <p class="mb-0">© Snow White | BSc (Hons) Ethical Hacking | Abertay University</p>
</footer>

<script>
// Elements 
const resetInput = document.getElementById('password');
const resetStrength = document.getElementById('resetStrength');
const toggleReset = document.getElementById('toggleResetPassword');

const confirmInput = document.getElementById('confirm');
const toggleConfirm = document.getElementById('toggleConfirmPassword');

// Create a match indicator for confirm passphrase 
let matchIndicator = document.createElement('div');
matchIndicator.className = 'form-text';
confirmInput.parentNode.appendChild(matchIndicator);

// Length indicator for new passphrase 
if (resetInput && resetStrength) {
    resetInput.addEventListener('input', () => {
        const length = resetInput.value.length;
        let msg = `Length: ${length} characters`;
        if (length >= 16) msg += " (strong 👍)";
        else if (length >= 12) msg += " (good)";
        else if (length > 0) msg += " (too short)";
        resetStrength.textContent = msg;

        // Update match indicator when new passphrase changes
        updateMatchIndicator();
    });
}

// Show/hide toggle for new passphrase 
if (toggleReset && resetInput) {
    toggleReset.addEventListener('click', () => {
        const hidden = resetInput.type === "password";
        resetInput.type = hidden ? "text" : "password";
        toggleReset.textContent = hidden ? "Hide" : "Show";
    });
}

// Show/hide toggle for confirm passphrase
if (toggleConfirm && confirmInput) {
    toggleConfirm.addEventListener('click', () => {
        const hidden = confirmInput.type === "password";
        confirmInput.type = hidden ? "text" : "password";
        toggleConfirm.textContent = hidden ? "Hide" : "Show";
    });
}

// Real-time match checking 
function updateMatchIndicator() {
    if (!confirmInput.value) {
        matchIndicator.textContent = '';
        return;
    }
    if (resetInput.value === confirmInput.value) {
        matchIndicator.textContent = "✅ Passphrases match";
        matchIndicator.style.color = "green";
    } else {
        matchIndicator.textContent = "❌ Passphrases do not match";
        matchIndicator.style.color = "red";
    }
}

// Update on confirm input as well
confirmInput.addEventListener('input', updateMatchIndicator);

// Focus on error alert for screen readers
const alertBox = document.getElementById('form-alert');
if (alertBox) alertBox.focus();
</script>

<script src="javascript/prefs.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
        crossorigin="anonymous"></script>
</body>
</html>