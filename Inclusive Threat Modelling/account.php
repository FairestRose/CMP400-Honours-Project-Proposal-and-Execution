<?php
session_start();

require_once __DIR__ . "/auth.php";

/* Prevent back-button showing cached protected pages */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION["username"])) {
  header("Location: login.php?error=login_required");
  exit;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inclusive Threat Modelling – Account</title>
  <!-- Load prefs.js FIRST so HP_PREFS exists -->
  <script src="javascript/prefs.js"></script>


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9"
        crossorigin="anonymous">

  <link rel="stylesheet" href="css/style.css">
</head>

<body class="d-flex flex-column min-vh-100">
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <nav>
    <?php include_once "includes/links.php" ?>
  </nav>

  <main class="flex-grow-1" id="main-content">
    <div class="container py-4">

      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1 class="h3 mb-0">Account</h1>
        <form action="logout.php" method="post" class="m-0">
          <button type="submit" class="btn btn-outline-danger">Log out</button>
        </form>
      </div>

      <?php if ($status === "login_success"): ?>
        <div class="alert alert-success" role="status" aria-live="polite">
          Login successful. You are logged in as <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong>.
        </div>
      <?php else: ?>
        <div class="alert alert-success" role="status" aria-live="polite">
          You are logged in as <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong>.
        </div>
      <?php endif; ?>

      <!--  Preferences saved message  -->
      <div id="prefsMessage"
           class="alert alert-success d-none"
           role="status"
           aria-live="polite">
        Preferences saved. Your accessibility settings are now active.
      </div>

      <p class="text-muted mb-4">
        Use the options below to adjust accessibility preferences for this prototype, then continue to the demo tasks.
      </p>

      <!-- Accessibility / preference controls -->
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <h2 class="h5">Accessibility options</h2>
          <p class="small text-muted">
            These settings are stored on this device only (local browser storage).
          </p>

          <div class="row g-3">
            <div class="col-md-6">
              <label for="textSize" class="form-label">Text size</label>
              <select id="textSize" class="form-select" aria-describedby="textSizeHelp">
                <option value="100">Default</option>
                <option value="110">Larger</option>
                <option value="120">Largest</option>
              </select>
              <div id="textSizeHelp" class="form-text">
                Increases text size to reduce strain and cognitive load.
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-check mt-4 pt-2">
                <input class="form-check-input" type="checkbox" id="reducedMotion">
                <label class="form-check-label" for="reducedMotion">
                  Reduce motion/animations
                </label>
              </div>

              <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" id="highContrast">
                <label class="form-check-label" for="highContrast">
                  High contrast mode
                </label>
              </div>
            </div>
          </div>

          <button type="button" class="btn btn-primary mt-3" id="savePrefs">
            Save preferences
          </button>

          <p class="small text-muted">
  Changes apply instantly. Click <strong>Save preferences</strong> to store them on this device.
</p>
        </div>
      </div>

      <div class="card shadow-sm mb-4">
  <div class="card-body">
    <h2 class="h5">Recovery Device</h2>
    <p class="small text-muted">
      Register this device to allow passphrase recovery using biometrics or PIN.
    </p>

    <div class="alert alert-info">
  <strong>Tip:</strong> If you cannot use this device, you can choose a phone or another authenticator during the next step (look for “This will be saved to your Windows device. Change)".
</div>

    <button id="registerDevice" class="btn btn-primary">
      Create a passkey (recommended)
    </button>

    <p id="registerStatus" class="small text-muted mt-4 d-none"></p>
  </div>
</div>

      <!-- Next steps -->
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h5">Continue</h2>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="demo.php">Go to Demo hub</a>
            <a class="btn btn-outline-primary" href="registration.php">Create another demo account</a>
            <a class="btn btn-outline-primary" href="simulatedRecovery.php"> Account recovery</a>
          </div>
        </div>
      </div>

    </div>
  </main>

    <footer class="footer text-center py-2 mt-auto">
    <p class="mb-0">© Snow White | BSc (Hons) Ethical Hacking | Abertay University</p>
  </footer>
  <script>
(() => {
  const textSize = document.getElementById('textSize');
  const reducedMotion = document.getElementById('reducedMotion');
  const highContrast = document.getElementById('highContrast');
  const saveBtn = document.getElementById('savePrefs');
  const messageBox = document.getElementById('prefsMessage');

  if (!textSize || !reducedMotion || !highContrast || !saveBtn) return;

  
  // Load saved preferences
  const saved = window.HP_PREFS?.loadPrefs?.() || {};

  function applyToUI(prefs) {
    textSize.value = String(prefs.textSize ?? 100);
    reducedMotion.checked = !!prefs.reducedMotion;
    highContrast.checked = !!prefs.highContrast;
  }

  function applyLive(prefs) {
    // Use central system if available
    if (window.HP_PREFS?.applyPrefs) {
      window.HP_PREFS.applyPrefs(prefs);
    } else {
      // fallback
      document.documentElement.style.fontSize = (prefs.textSize || 100) + "%";
      document.body.classList.toggle("reduced-motion", !!prefs.reducedMotion);
      document.body.classList.toggle("high-contrast", !!prefs.highContrast);
    }
  }

  function getPrefs() {
    return {
      textSize: parseInt(textSize.value, 10) || 100,
      reducedMotion: reducedMotion.checked,
      highContrast: highContrast.checked
    };
  }

  // The Initial load
  applyToUI(saved);
  applyLive(saved);

  // Live Preview 
  function updateLive() {
    applyLive(getPrefs());
  }

  textSize.addEventListener('input', updateLive);
  reducedMotion.addEventListener('change', updateLive);
  highContrast.addEventListener('change', updateLive);


  // Save / Confirm Button
  saveBtn.addEventListener('click', () => {
    const prefs = getPrefs();

    // Persist to storage
    if (window.HP_PREFS?.savePrefs) {
      window.HP_PREFS.savePrefs(prefs);
    } else {
      localStorage.setItem("hp_prefs", JSON.stringify(prefs));
    }

    
    applyLive(prefs);

    // Confirmation message
    if (messageBox) {
      messageBox.classList.remove('d-none');
      messageBox.textContent = "Preferences saved ✔";
      setTimeout(() => messageBox.classList.add('d-none'), 3000);
    }
  });

})();
</script>

<script>
// 1. Grab the HTML elements
const btn = document.getElementById("registerDevice");
const status = document.getElementById("registerStatus");

// 2. HELPER: Safely converts Base64URL (or PHP Binary wrappers) to a Uint8Array
const base64UrlToUint8Array = (base64url) => {
    let base64 = String(base64url);
    
    // Strip the PHP =?BINARY?B? ... ?= wrapper if it exists ---
    if (base64.startsWith("=?BINARY?B?") && base64.endsWith("?=")) {
        base64 = base64.substring(11, base64.length - 2);
    }
    
    // Swap the Base64URL characters back to Standard Base64
    base64 = base64.replace(/-/g, '+').replace(/_/g, '/');
    
    // Strip out all invisible characters, spaces, and newlines
    base64 = base64.replace(/[^A-Za-z0-9\+\/]/g, '');
    
    // Add the exact right amount of padding
    while (base64.length % 4 !== 0) {
        base64 += '=';
    }
    
    // Safely decode
    const rawData = window.atob(base64);
    const outputArray = new Uint8Array(rawData.length);
    for (let i = 0; i < rawData.length; ++i) {
        outputArray[i] = rawData.charCodeAt(i);
    }
    return outputArray;
};

// 3. HELPER: Converts ArrayBuffer to Base64URL for the server
const bufferToBase64Url = (buffer) => {
    return btoa(String.fromCharCode(...new Uint8Array(buffer)))
        .replace(/\+/g, '-').replace(/\//g, '_').replace(/=/g, '');
};

// 4. The main click event
btn.onclick = async () => {
  status.classList.remove('d-none');
  status.textContent = "Waiting for device...";

  try {
    const res = await fetch("createChallenge.php");
    const rawText = await res.text();
    const serverResponse = JSON.parse(rawText);
    
    // Extract the nested publicKey options
    const publicKeyOptions = serverResponse.publicKey ? serverResponse.publicKey : serverResponse;

    // Safely decode the challenge and user ID using our updated helper
    publicKeyOptions.challenge = base64UrlToUint8Array(publicKeyOptions.challenge);
    publicKeyOptions.user.id = base64UrlToUint8Array(publicKeyOptions.user.id);

    // Ask the device/browser to create the passkey
    const credential = await navigator.credentials.create({ publicKey: publicKeyOptions });

    // Save the ID to local storage so recoveryOptions.php can use it later
    localStorage.setItem("credId", credential.id);

    // Prepare the full cryptographic proof for the server
    const payload = {
        clientDataJSON: bufferToBase64Url(credential.response.clientDataJSON),
        attestationObject: bufferToBase64Url(credential.response.attestationObject)
    };

    // Send the proof to saveCredential.php
    const saveRes = await fetch("saveCredential.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(payload)
    });

    const result = await saveRes.json();

    if (result.success) {
        status.textContent = "Passkey registered securely! ✔️";
        btn.disabled = true; 
    } else {
        status.textContent = "Failed to save passkey: " + result.error;
    }

  } catch (err) {
    console.error("Passkey creation failed:", err);
    status.textContent = "Registration cancelled or failed. Check console for details.";
  }
};
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
