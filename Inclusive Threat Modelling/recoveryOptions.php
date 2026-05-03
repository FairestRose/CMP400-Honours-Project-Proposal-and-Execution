<?php
session_start();
$userId = $_SESSION["user_id"] ?? null;
$username = $_SESSION["recovery_username"] ?? null;
$token = $_SESSION["recovery_step_token"] ?? '';

if (!$userId) {
    require_once "includes/connectionString.php";

    $stmt = mysqli_prepare($conn, "SELECT id FROM users1 WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $userId);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    $_SESSION["user_id"] = $userId;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inclusive Threat Modelling – Recovery Options</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
      rel="stylesheet" crossorigin="anonymous">
<link rel="stylesheet" href="css/style.css">
</head>

<body class="d-flex flex-column min-vh-100">

<a class="skip-link" href="#main-content">Skip to main content</a>

<nav>
  <?php include_once "includes/links.php" ?>
</nav>

<main id="main-content" class="flex-grow-1">
<div class="container py-4">

  <h1 class="h3 mb-3">Recovery Options</h1>

  <div class="alert alert-info">
    If an account exists for <strong><?= $username ?></strong>, choose a recovery method.
  </div>

  <!--  SUCCESS MESSAGE (hidden by default) -->
  <div id="successBox" class="alert alert-success d-none" role="status" tabindex="-1">
    ✅ Device approved successfully. Taking you to reset your passphrase…
  </div>

  <div class="row g-3">

    <!--  DEVICE APPROVAL -->
    <div class="col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-body">

          <h2 class="h5">Approve on this device</h2>
          <p class="small text-muted">
            Use your device (fingerprint, face, or PIN). No typing required.
          </p>

          <!-- Status message -->
          <p id="deviceStatus" class="small text-muted mb-2 d-none">
            Waiting for device approval…
          </p>

          <!-- Fallback message -->
          <p id="webauthnFallback" class="small text-danger mt-2 d-none">
            Device approval isn’t available on this browser.
            Please use the recovery code option.
          </p>

          <button id="approveDevice" class="btn btn-primary">
            Approve on this device
          </button>

        </div>
      </div>
    </div>

    <!-- RECOVERY CODE -->
    <div class="col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-body">

          <h2 class="h5">Use a recovery code</h2>
          <p class="small text-muted mb-2">
            Generates a one-time code you can copy and paste.
          </p>

          <form action="processRecoveryVerify.php" method="post">
            <input type="hidden" name="method" value="code">
            <input type="hidden" name="token" value="<?= $token ?>">
            <button type="submit" class="btn btn-outline-primary">
              Generate code
            </button>
          </form>

        </div>
      </div>
    </div>

  </div>

  <!-- Back button -->
  <div class="mt-4 d-flex justify-content-between">
    <a href="simulatedRecovery.php" class="btn btn-outline-secondary">
      ← Start again
    </a>
  </div>

</div>
</main>

<footer class="footer text-center py-2 mt-auto">
  <p class="mb-0">© Snow White | BSc (Hons) Ethical Hacking | Abertay University</p>
</footer>

<script>
const approveBtn = document.getElementById('approveDevice');
const fallbackMsg = document.getElementById('webauthnFallback');
const statusMsg = document.getElementById('deviceStatus');
const successBox = document.getElementById('successBox');

if (!window.PublicKeyCredential) {
  approveBtn.disabled = true;
  fallbackMsg.classList.remove('d-none');
}

// 1. HELPER: Safely converts Base64URL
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

approveBtn.addEventListener('click', async () => {
  approveBtn.disabled = true;
  statusMsg.classList.remove('d-none');
  approveBtn.textContent = "Waiting for device…";

  try {
    // A. Ask server for challenge
    const resChallenge = await fetch("recoveryChallenge.php");
    const rawText = await resChallenge.text();
    const serverResponse = JSON.parse(rawText);
    
    // Auto-detect layout
    const publicKeyOptions = serverResponse.publicKey ? serverResponse.publicKey : serverResponse;

    //  Safely decode challenge
    publicKeyOptions.challenge = base64UrlToUint8Array(publicKeyOptions.challenge);

    //  Prompt the user for their passkey!
    const assertion = await navigator.credentials.get({ publicKey: publicKeyOptions });

    //  Package the proof for the server
    const payload = {
      credentialId: assertion.id, 
      clientDataJSON: bufferToBase64Url(assertion.response.clientDataJSON),
      authenticatorData: bufferToBase64Url(assertion.response.authenticatorData),
      signature: bufferToBase64Url(assertion.response.signature)
    };

    //  Verify with the database
    const res = await fetch("verifyDevice.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload)
    });

    const result = await res.json();

    if (result.success) {
      successBox.classList.remove('d-none');
      successBox.focus();
      statusMsg.classList.add('d-none');
      approveBtn.style.display = "none";

      setTimeout(() => {
        window.location.href = "resetPassword.php";
      }, 1500);
    } else {
      console.error(result.error);
      alert("Device not recognised: " + result.error);
    }

  } catch (err) {
    console.error(err);
    alert("Authentication failed or cancelled");
  }

  approveBtn.disabled = false;
  approveBtn.textContent = "Approve on this device";
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>

</body>
</html>