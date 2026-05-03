<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inclusive Threat Modelling – Demo</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9"
        crossorigin="anonymous">

  <link rel="stylesheet" href="css/style.css">
  <script src="javascript/script.js"></script>
</head>

<body class="d-flex flex-column min-vh-100">
  <a id="top"></a>

  <a href="#main-content" class="skip-link">Skip to main content</a>

  <nav>
    <?php include_once "includes/links.php" ?>
  </nav>

  <main class="flex-grow-1" id="main-content">
    <div class="container py-4">

      <h1 class="h3 mb-0">Demo</h1>

      <p class="visually-hidden">
        The following section contains interactive cards. Select a card to open registration, login, or account recovery.
      </p>

      <p class="text-muted">
        This prototype implements the threat model and accessibility guidelines developed for the project.
        Participants can register, log in, and look at account recovery options that are used to support people with Multiple Sclerosis.
      </p>

      <div class="mt-4">
        <div class="game-box">
          <div class="row g-3">

            <div class="col-md-4 col-sm-6">
              <a href="registration.php" class="text-decoration-none" aria-label="Go to registration page">
                <div class="card h-100 shadow-sm">
                  <div class="card-body text-center">
                    <h5 class="card-title">Registration</h5>
                    <img src="images/join.gif"
                         class="panel-gif img-fluid mx-auto d-block"
                         alt="Go to registration">
                  </div>
                  <div class="addi-info p-2 text-center">
                    <h6 class="mb-0">Click to enter</h6>
                  </div>
                </div>
              </a>
            </div>

            <div class="col-md-4 col-sm-6">
              <a href="login.php" class="text-decoration-none" aria-label="Go to login page">
                <div class="card h-100 shadow-sm">
                  <div class="card-body text-center">
                    <h5 class="card-title">Login</h5>
                    <img src="images/login.gif"
                         class="panel-gif img-fluid mx-auto d-block"
                         alt="Go to login">
                  </div>
                  <div class="addi-info p-2 text-center">
                    <h6 class="mb-0">Click to enter</h6>
                  </div>
                </div>
              </a>
            </div>

            <div class="col-md-4 col-sm-12">
              <a href="accountRecovery.php" class="text-decoration-none" aria-label="Go to account recovery page">
                <div class="card h-100 shadow-sm">
                  <div class="card-body text-center">
                    <h5 class="card-title">Account Recovery</h5>
                    <img src="images/recovery.gif" 
                         class="panel-gif img-fluid mx-auto d-block"
                         alt="Go to recovery">
                  </div>
                  <div class="addi-info p-2 text-center">
                    <h6 class="mb-0">Click to enter</h6>
                  </div>
                </div>
              </a>
            </div>

          </div> </div>
      </div>

      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
        <a href="javascript:history.back()" class="btn btn-secondary">← Back</a>
        <a href="#top" class="btn btn-outline-secondary">↑ Return to top</a>
      </div>

    </div>
  </main>

  <footer class="footer text-center py-2 mt-auto">
    <p class="mb-0">© Snow White | BSc (Hons) Ethical Hacking | Abertay University</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
          crossorigin="anonymous"></script>
</body>
</html>
