<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inclusive Threat Modelling – Guidelines</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9"
        crossorigin="anonymous">

  <link rel="stylesheet" href="css/style.css">
  <script src="javascript/script.js"></script>
</head>

<body class="d-flex flex-column min-vh-100">
  <!-- Skip link (keyboard accessibility) -->
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <div id="top"></div>

  <nav>
    <?php include_once "includes/links.php" ?>
  </nav>

  <!-- Main content target for skip link -->
  <main id="main-content" class="flex-grow-1">
    <div class="container py-4">

      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1 class="h3 mb-0">Guidelines</h1>
        <a href="javascript:history.back()" class="btn btn-secondary">← Back</a>
      </div>

      <p class="text-muted">
        These Inclusive Security Guidelines translate findings from the literature review, WCAG 2.2 accessible authentication,
        and the STRIDE/LINDDUN threat modelling into practical design recommendations for authentication and account recovery
        experiences for users with Multiple Sclerosis (MS).
      </p>

      <!-- Download card -->
<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h2 class="h5 mb-2">Download Guidelines</h2>
    <p class="small text-muted mb-3">
      Two versions are available depending on your needs.
    </p>

    <div class="row g-3">
      <!-- Academic version -->
      <div class="col-md-6">
        <div class="border rounded p-3 h-100">
          <h3 class="h6">Full Academic Guidelines</h3>
          <p class="small text-muted">
            Detailed guideline set mapped to STRIDE, LINDDUN, and WCAG 2.2.
            Recommended for marking and technical review.
          </p>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-primary btn-sm"
               href="assets/guidelines/Inclusive_Security_Guidelines.pdf"
               download>
              Download PDF
            </a>
            <a class="btn btn-outline-secondary btn-sm"
               href="assets/guidelines/Inclusive_Security_Guidelines.docx"
               download>
              Download DOCX
            </a>
          </div>
        </div>
      </div>

      <!-- Practitioner version -->
      <div class="col-md-6">
        <div class="border rounded p-3 h-100">
          <h3 class="h6">Practitioner Quick Guide</h3>
          <p class="small text-muted">
            Plain-language summary for healthcare professionals, charities,
            and non-academic stakeholders.
          </p>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-success btn-sm"
               href="assets/guidelines/Inclusive_Security_Practitioner_Guide.pdf"
               download>
              Download PDF
            </a>
            <a class="btn btn-outline-secondary btn-sm"
               href="assets/guidelines/Inclusive_Security_Practitioner_Guide.docx"
               download>
              Download DOCX
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


    <div class="alert alert-info small">
  <strong>How to use these guidelines:</strong>
  These guidelines are intended to support designers, developers, and security
  practitioners in evaluating and improving authentication and account recovery
  systems. They should be applied alongside existing security best practices,
  with particular attention to users experiencing cognitive, motor, or sensory
  impairments such as those associated with Multiple Sclerosis.
</div>


      <!-- Guideline sections -->
      <h2 class="h4 mb-3">Guideline Sections</h2>

      <p class="visually-hidden">
  The following guideline sections can be expanded or collapsed using the keyboard or mouse.
</p>


      <div class="accordion" id="guidelinesAccordion">

        <div class="accordion-item">
          <h2 class="accordion-header" id="g1">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#c1" aria-expanded="true" aria-controls="c1">
              1) Reduce cognitive load (MS fatigue / cognitive fog)
            </button>
          </h2>
          <div id="c1" class="accordion-collapse collapse show" aria-labelledby="g1" data-bs-parent="#guidelinesAccordion">
            <div class="accordion-body">
              <ul class="mb-0">
                <li>Use plain language and short instructions (avoid jargon).</li>
                <li>Avoid memory-heavy steps (e.g., “recall a password hint”).</li>
                <li>Minimise time pressure and allow retry without penalty.</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header" id="g2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c2" aria-expanded="false" aria-controls="c2">
              2) Accessible authentication choices
            </button>
          </h2>
          <div id="c2" class="accordion-collapse collapse" aria-labelledby="g2" data-bs-parent="#guidelinesAccordion">
            <div class="accordion-body">
              <ul class="mb-0">
                <li>Prefer phishing-resistant methods (e.g., passkeys) where possible.</li>
                <li>Provide alternatives to transcription-heavy 2FA (avoid long code entry).</li>
                <li>Support assistive tech and clear focus order / keyboard navigation.</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header" id="g3">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c3" aria-expanded="false" aria-controls="c3">
              3) Account recovery that avoids lockout spirals
            </button>
          </h2>
          <div id="c3" class="accordion-collapse collapse" aria-labelledby="g3" data-bs-parent="#guidelinesAccordion">
            <div class="accordion-body">
              <ul class="mb-0">
                <li>Offer multiple recovery routes (email + device approval, not CAPTCHA-only).</li>
                <li>Use consistent, supportive error messages and clear next steps.</li>
                <li>Use adaptive rate limiting (avoid harsh lockouts for repeated mistakes).</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header" id="g4">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c4" aria-expanded="false" aria-controls="c4">
              4) Privacy + transparency (LINDDUN focus)
            </button>
          </h2>
          <div id="c4" class="accordion-collapse collapse" aria-labelledby="g4" data-bs-parent="#guidelinesAccordion">
            <div class="accordion-body">
              <ul class="mb-0">
                <li>Use uniform responses to prevent account detectability (no enumeration).</li>
                <li>Explain what happens after login/recovery in simple language.</li>
                <li>Minimise personal data collected and displayed in alerts.</li>
              </ul>
            </div>
          </div>
        </div>
      </div><!-- /accordion -->

      <!-- Bottom controls -->
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
        <a href="#top" class="btn btn-outline-secondary">↑ Return to top</a>
      </div>

    </div>
  </main>

 <footer class="footer text-center py-2 mt-auto">
    <p class="mb-0">© Snow White | BSc (Hons) Ethical Hacking | Abertay University</p>
  </footer>

  <script src="https://code.jquery.com/jquery-3.7.0.min.js"
          integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g="
          crossorigin="anonymous"></script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
          crossorigin="anonymous"></script>
</body>
</html>
