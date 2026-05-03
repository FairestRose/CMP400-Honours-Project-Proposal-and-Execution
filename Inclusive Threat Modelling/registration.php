<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inclusive Threat Modelling –Registration</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9"
        crossorigin="anonymous">

  <link rel="stylesheet" href="css/style.css">
</head>

<body class="d-flex flex-column min-vh-100">
  <!-- Skip link -->
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <div id="top"></div>

  <!-- Navigation -->
  <nav>
    <?php include_once "includes/links.php" ?>
  </nav>

  <main id="main-content" class="flex-grow-1">
    <div class="container py-4">

      <!-- Header row -->
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1 class="h3 mb-0">Registration</h1>
        <a href="javascript:history.back()" class="btn btn-secondary">← Back</a>
      </div>

      <p class="text-muted mb-4">
        Create an account for the prototype. This is a research demonstrator and does not require personal information.
      </p>

      <!-- Success / error messages -->
      <?php if (isset($_GET["status"]) && $_GET["status"] === "success"): ?>
        <div class="alert alert-success" role="alert">
          Registration complete (prototype). You can now proceed to <a href="login.php" class="alert-link">Login</a>.
        </div>
      <?php endif; ?>

      <?php if (isset($_GET["error"])): ?>
        <div class="alert alert-danger" role="alert">
          <?php
            // Keep messages plain-language and non-technical
            $error = $_GET["error"];
            if ($error === "missing") echo "Please complete all required fields.";
            else if ($error === "mismatch") echo "Passwords do not match. Please try again.";
            else if ($error === "weak") echo "Please choose a password with at least 8 characters.";
            else if ($error === "taken") echo "That username is not available. Please choose another.";
            else if ($error === "invalid_username") echo "Please choose a username between 3 and 30 characters.";
            else if ($error === "generic") echo "Registration unsuccessful. Please try again.";
            else echo "Registration unsuccessful. Please try again.";
          ?>
        </div>
      <?php endif; ?>

      <!-- Registration form card -->
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h5 mb-3">Account details</h2>

          <form action="processRegistration.php" method="post" novalidate aria-describedby="prototype-note">

            <p id="prototype-note" class="small text-muted">
              Prototype note: Please do not use your real password. No email address is required.
            </p>

            <!-- Username -->
            <div class="mb-3">
              <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
              <input type="text"
                     class="form-control"
                     id="username"
                     name="username"
                     autocomplete="username"
                     required
                     aria-required="true"
                     maxlength="30">
              <div class="form-text">
                Use a non-identifying username (e.g., demo_user1).
              </div>
            </div>

            <!-- Passphrase guidance (reduces cognitive load) -->
            <div class="mb-3">
              <p class="mb-2 fw-semibold">Passphrase guidance</p>
              <ul class="small text-muted mb-0">
                <li>At least 8 characters</li>
                <li>Avoid using a real password</li>
              </ul>
            </div>

             <!-- Passphrase -->
<div class="mb-3">
  <label for="password" class="form-label">Passphrase <span class="text-danger">*</span></label>

  <div class="input-group">
    <input type="password"
           class="form-control"
           id="password"
           name="password"
           autocomplete="new-password"
           required
           minlength="8"
           aria-describedby="passwordHelp passwordStrength"
           aria-invalid="false">

    <button class="btn btn-outline-secondary"
            type="button"
            id="togglePassword"
            aria-label="Show password"
            aria-pressed="false">
      Show
    </button>
  </div>

  <div id="passwordHelp" class="form-text">
    Must be at least 12 characters.
  </div>

  <!-- Live region (screen reader announcements) -->
  <div id="passwordStrength"
       class="form-text mt-1"
       aria-live="polite"
       aria-atomic="true">
  </div>
</div>

<!-- Confirm passphrase -->
<div class="mb-3">
  <label for="confirm_password" class="form-label">Confirm Passphrase <span class="text-danger">*</span></label>

  <div class="input-group">
    <input type="password"
           class="form-control"
           id="confirm_password"
           name="confirm_password"
           autocomplete="new-password"
           required
           minlength="8"
           aria-describedby="matchStatus"
           aria-invalid="false">

    <button class="btn btn-outline-secondary"
            type="button"
            id="toggleConfirmPassword"
            aria-label="Show confirm password"
            aria-pressed="false">
      Show
    </button>
  </div>

  <!-- Live Region (screen reader announcements) -->
  <div id="matchStatus"
       class="form-text mt-1"
       aria-live="polite"
       aria-atomic="true">
  </div>
</div>

            <!-- Optional choice -->
            <div class="form-check mb-4">
              <input class="form-check-input" type="checkbox" value="1" id="remember_device" name="remember_device">
              <label class="form-check-label" for="remember_device">
                Remember this device
              </label>
              <div class="form-text">
                <div class="form-text">
  Keeps you signed in on this device for 30 days (do not use on shared devices).
</div>
              </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-primary">
                Create account
              </button>

              <a href="login.php" class="btn btn-outline-secondary">
                Go to login
              </a>
            </div>
          </form>
        </div>
      </div>

      <!-- Bottom controls -->
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
        <a href="#top" class="btn btn-outline-secondary">↑ Return to top</a>
      </div>

    </div>
  </main>

<footer class="footer text-center py-2 mt-auto">
    <p class="mb-0">© Snow White | BSc (Hons) Ethical Hacking | Abertay University</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
          crossorigin="anonymous"></script>



<script>
  const saved = JSON.parse(localStorage.getItem('hp_prefs') || '{}');

  if (saved.textSize) {
    document.documentElement.style.fontSize = saved.textSize + '%';
  }

  if (saved.reducedMotion) {
    document.body.classList.add('reduced-motion');
  }

  if (saved.highContrast) {
    document.body.classList.add('high-contrast');
  }
</script>

<script>
  const password = document.getElementById("password");
  const confirmPassword = document.getElementById("confirm_password");

  const togglePassword = document.getElementById("togglePassword");
  const toggleConfirmPassword = document.getElementById("toggleConfirmPassword");

  const strengthText = document.getElementById("passwordStrength");
  const matchText = document.getElementById("matchStatus");

//toggle password visibility (accessibility + usability)
  function toggleField(input, button, label) {
    const isHidden = input.type === "password";
    input.type = isHidden ? "text" : "password";

    button.textContent = isHidden ? "Hide" : "Show";
    button.setAttribute("aria-pressed", isHidden ? "true" : "false");
    button.setAttribute(
      "aria-label",
      isHidden ? `Hide ${label}` : `Show ${label}`
    );
  }

  togglePassword.addEventListener("click", () => {
    toggleField(password, togglePassword, "password");
  });

  toggleConfirmPassword.addEventListener("click", () => {
    toggleField(confirmPassword, toggleConfirmPassword, "confirm password");
  });

//password strength checker (tuned for passphrases, with plain-language feedback)
  function checkStrength(value) {
  const length = value.length;

  // detect passphrase style (multiple words)
  const words = value.trim().split(/\s+/).length;

  let score = 0;

// Length contributes to strength, but passphrases can be strong without complex characters
  if (length >= 8) score++;
  if (length >= 12) score++;
  if (length >= 16) score++;

  // Bonus for multiple words (encourages passphrases)
  if (words >= 3) score++;

// Character variety can add strength but is not required for a strong passphrase, so it contributes less to the score
  if (/[A-Z]/.test(value)) score++;
  if (/[0-9]/.test(value)) score++;
  if (/[^A-Za-z0-9\s]/.test(value)) score++;


  if (length < 8) {
    return { text: "Too short", state: "bad" };
  }

  if (score <= 2) {
    return { text: "Weak passphrase", state: "bad" };
  }

  if (score === 3 || score === 4) {
    return { text: "Good passphrase", state: "warn" };
  }

  return { text: "Strong passphrase", state: "good" };
}


//live validation updates (immediate feedback reduces cognitive load and frustration)
  function updateValidation() {
    const p1 = password.value;
    const p2 = confirmPassword.value;

    // Strength 
    if (p1.length > 0) {
      const strength = checkStrength(p1);
      strengthText.textContent = strength.text;

    strengthText.className = "form-text mt-1 " +
  (strength.state === "good" ? "text-success" :
   strength.state === "warn" ? "text-primary" : "text-danger");

      // accessibility state
      password.setAttribute("aria-invalid", strength.state === "bad" ? "true" : "false");

    } else {
      strengthText.textContent = "";
    }

    // Match check 
    if (p2.length > 0) {
      if (p1 === p2) {
        matchText.textContent = "Passwords match";

        confirmPassword.setAttribute("aria-invalid", "false");
      } else {
        matchText.textContent = "Passwords do not match";

        confirmPassword.setAttribute("aria-invalid", "true");
      }
    } else {
      matchText.textContent = "";
    }
  }

  password.addEventListener("input", updateValidation);
  confirmPassword.addEventListener("input", updateValidation);
</script>
</body>
</html>
