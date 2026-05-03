<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inclusive Threat Modelling – Threat Model</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9"
        crossorigin="anonymous">

  <link rel="stylesheet" href="css/style.css">
  <script src="javascript/script.js"></script>
</head>

<body class="d-flex flex-column min-vh-100">
  <a href="#main-content" class="skip-link">Skip to main content</a>
  <nav>
    <?php include_once "includes/links.php" ?>
  </nav>

  <a id="top"></a>
<a href="#main-content" class="skip-link">Skip to main content</a>



    <div class="container py-4">

      <!-- Header row: title + back button -->
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1 class="h3 mb-0">Threat Model</h1>
        <a href="javascript:history.back()" class="btn btn-secondary">← Back</a>
      </div>

      <!-- Intro -->
      <p class="text-muted mb-4">
        This page presents the system context and Level 1 data flow diagram used to scope the threat modelling,
        alongside STRIDE (security) and LINDDUN (privacy) analysis outputs for the Accessible Authentication &
        Account Recovery prototype.
      </p>

<p class="small text-muted">
  For an explanation of framework selection and MS-specific adaptations,
  <a href="methodology.php">view the threat modelling rationale</a>.
</p>


      <!-- Diagrams -->
      <div class="row g-4 mb-5">
        <!-- System Context Diagram -->
        <div class="col-lg-6">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <h2 class="h5">Figure 1 — System Context Diagram</h2>
              <p class="text-muted small mb-3">
                Actors, trust boundaries, and external dependencies for authentication and recovery.
              </p>

              <!-- Preview image -->
              <a href="assets/threat-model/System_Context_Diagram.png" target="_blank" rel="noopener">
                <img src="assets/threat-model/System_Context_Diagram.png"
                     class="img-fluid rounded border"
                     alt="System Context Diagram preview">
              </a>

              <div class="d-flex flex-wrap gap-2 mt-3">
                <a class="btn btn-outline-primary btn-sm"
                   href="assets/threat-model/System_Context_Diagram.pdf"
                   download>Download PDF</a>

                <a class="btn btn-outline-secondary btn-sm"
                   href="assets/threat-model/System_Context_Diagram.png"
                   download>Download PNG</a>

                <a class="btn btn-outline-dark btn-sm"
                   href="assets/threat-model/System_Context_Diagram.drawio"
                   download>Download .drawio</a>
              </div>
            </div>
          </div>
        </div>

        <!-- DFD Level 1 -->
        <div class="col-lg-6">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <h2 class="h5">Figure 2 — Level 1 Data Flow Diagram</h2>
              <p class="text-muted small mb-3">
                Processes (P1–P4), data stores (D1–D3), and flows for registration, login, recovery, and session management.
              </p>

              <a href="assets/threat-model/DFD_Level1.png" target="_blank" rel="noopener">
                <img src="assets/threat-model/DFD_Level1.png"
                     class="img-fluid rounded border"
                     alt="Level 1 Data Flow Diagram preview">
              </a>

              <div class="d-flex flex-wrap gap-2 mt-3">
                <a class="btn btn-outline-primary btn-sm"
                   href="assets/threat-model/DFD_Level1.pdf"
                   download>Download PDF</a>

                <a class="btn btn-outline-secondary btn-sm"
                   href="assets/threat-model/DFD_Level1.png"
                   download>Download PNG</a>

                <a class="btn btn-outline-dark btn-sm"
                   href="assets/threat-model/DFD_Level1.drawio"
                   download>Download .drawio</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Threat Analysis Outputs -->
      <h2 class="h4 mb-3">Threat Analysis Outputs</h2>

      <p class="visually-hidden">
  The following sections can be expanded or collapsed. Use Tab to focus a section heading, then press Enter or Space to toggle.
</p>


      <div class="accordion mb-4" id="threatTables">
        <!-- STRIDE -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingStride">
            <button class="accordion-button" type="button"
                    data-bs-toggle="collapse" data-bs-target="#collapseStride"
                    aria-expanded="true" aria-controls="collapseStride">
              STRIDE — Security Threats (P1–P4)
            </button>
          </h2>

          <div id="collapseStride" class="accordion-collapse collapse show"
               aria-labelledby="headingStride" data-bs-parent="#threatTables">
            <div class="accordion-body">
              <p class="mb-3">
                STRIDE was applied to each process and major data flow to identify security threats and mitigation actions,
                with emphasis on risks that disproportionately affect users with MS (e.g., phishing susceptibility, lockout spirals).
              </p>

              <div class="d-flex flex-wrap gap-2 mb-3">
                <a class="btn btn-primary btn-sm"
                   href="assets/threat-model/STRIDE_Threat_Table.pdf"
                   download>Download STRIDE Table (PDF)</a>

                <a class="btn btn-outline-secondary btn-sm"
                   href="assets/threat-model/STRIDE_Threat_Table.docx"
                   download>Download (DOCX)</a>
              </div>

              <ul class="small text-muted mb-0">
                <li>Key focus: phishing/spoofing, lockout/DoS, recovery takeover, session hijacking.</li>
                <li>Inclusive design lens: reduce cognitive load, improve error recovery, provide alternative pathways.</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- LINDDUN -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingLinddun">
            <button class="accordion-button collapsed" type="button"
                    data-bs-toggle="collapse" data-bs-target="#collapseLinddun"
                    aria-expanded="false" aria-controls="collapseLinddun">
              LINDDUN — Privacy Threats (P1–P4)
            </button>
          </h2>

          <div id="collapseLinddun" class="accordion-collapse collapse"
               aria-labelledby="headingLinddun" data-bs-parent="#threatTables">
            <div class="accordion-body">
              <p class="mb-3">
                LINDDUN was used to evaluate privacy threats such as account detectability, linkability across channels,
                and user unawareness—especially during recovery flows.
              </p>

              <div class="d-flex flex-wrap gap-2 mb-3">
                <a class="btn btn-primary btn-sm"
                   href="assets/threat-model/LINDDUN_Privacy_Table.pdf"
                   download>Download LINDDUN Table (PDF)</a>

                <a class="btn btn-outline-secondary btn-sm"
                   href="assets/threat-model/LINDDUN_Privacy_Table.docx"
                   download>Download (DOCX)</a>
              </div>

              <ul class="small text-muted mb-0">
                <li>Key focus: account detectability, exposure via recovery channels, transparency and consent.</li>
                <li>Mitigation themes: uniform responses, minimised data, clear privacy feedback and explanations.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom controls -->
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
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
