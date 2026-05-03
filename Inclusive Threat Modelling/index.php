<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Inclusive Threat Modelling Project</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
        rel="stylesheet"
        crossorigin="anonymous">

  <link rel="stylesheet" href="css/style.css">
  <script src="javascript/script.js"></script>
</head>

<body class="d-flex flex-column min-vh-100">
  <!-- Skip link -->
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <!-- Navigation -->
  <nav>
    <?php include_once "includes/links.php" ?>
  </nav>

  <main class="flex-grow-1" id="main-content">
  <div class="container py-5">

    <div class="text-center mb-5">
      <h1 class="display-5 fw-bold">Inclusive Threat Modelling</h1>
      <p class="lead mt-3">
        Designing secure and accessible authentication systems for people living with Multiple Sclerosis (MS).
      </p>

      <a href="demo.php" class="btn btn-primary btn-lg mt-3">
        Try the Prototype
      </a>
    </div>

    <!-- IMAGE -->
    <div class="text-center mb-5">
      <img src="/~2302444/Honour's Project/images/image.png"
           alt="Inclusive Threat Modelling illustration"
           class="img-fluid rounded shadow">
    </div>

    <!-- PROJECT OVERVIEW CARDS -->
    <div class="row text-center g-4">

      <div class="col-md-4">
        <div class="card h-100 shadow-sm p-3">
          <h2 class="h5">The Problem</h2>
          <p>
            Authentication systems often overlook accessibility, creating barriers
            for users with cognitive, motor, and fatigue-related challenges.
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm p-3">
          <h2 class="h5">The Approach</h2>
          <p>
            This project applies inclusive threat modelling to identify usability
            and security risks in authentication and recovery systems.
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm p-3">
          <h2 class="h5">The Outcome</h2>
          <p>
            A working prototype and set of design guidelines demonstrating how
            accessibility and security can be achieved together.
          </p>
        </div>
      </div>
<div class="mt-5">

  <h2 class="text-center mb-4">Key Features</h2>

  <div class="row g-4">

    <div class="col-md-6">
      <div class="p-3 shadow-sm rounded bg-light">
        <h3 class="h6">Accessible Authentication</h3>
        <p>Designed to reduce cognitive and physical strain for users with MS.</p>
      </div>
    </div>

    <div class="col-md-6">
      <div class="p-3 shadow-sm rounded bg-light">
        <h3 class="h6">Secure Account Recovery</h3>
        <p>Balances usability with strong security practices.</p>
      </div>
    </div>

    <div class="col-md-6">
      <div class="p-3 shadow-sm rounded bg-light">
        <h3 class="h6">Inclusive Threat Modelling</h3>
        <p>Identifies risks created by accessibility barriers.</p>
      </div>
    </div>

    <div class="col-md-6">
      <div class="p-3 shadow-sm rounded bg-light">
        <h3 class="h6">Real Prototype</h3>
        <p>Interactive system demonstrating inclusive design in practice.</p>
      </div>
    </div>

  </div>

</div>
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
