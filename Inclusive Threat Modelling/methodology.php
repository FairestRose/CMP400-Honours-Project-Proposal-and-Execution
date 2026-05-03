<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inclusive Threat Modelling –Threat Modelling Methodology & Rationale</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9"
        crossorigin="anonymous">

  <link rel="stylesheet" href="css/style.css">
</head>

<body class="d-flex flex-column min-vh-100">

  <!-- Skip link -->
  <a class="skip-link" href="#main">Skip to main content</a>

  <!-- Anchor for return-to-top -->
  <div id="top"></div>

  <!-- Navigation -->
  <nav>
    <?php include_once "includes/links.php" ?>
  </nav>

  <main class="flex-grow-1" id="main">
    <div class="container py-4">

      <!-- Header row -->
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
          <h1 class="h3 mb-1">Threat Modelling Methodology</h1>
          <p class="text-muted mb-0">
            A short, accessible overview for demo participants, with full detail for marking.
          </p>
        </div>

        <a href="threatmodel.php" class="btn btn-secondary btn-sm">
          ← Back to Threat Model
        </a>
      </div>

      <!-- QUICK SUMMARY -->
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <h2 class="h5 mb-2">Quick summary (for demo participants)</h2>
          <ul class="mb-0">
            <li><strong>Scope:</strong> Accessible authentication and account recovery (registration, login, recovery, sessions).</li>
            <li><strong>Diagrams:</strong> System Context Diagram + Level 1 Data Flow Diagram were used to define boundaries and flows.</li>
            <li><strong>Security lens:</strong> <strong>STRIDE</strong> identified threats like phishing/spoofing, lockout/DoS, takeover, and session risks.</li>
            <li><strong>Privacy lens:</strong> <strong>LINDDUN</strong> identified risks like account detectability, linkability, disclosure, and user unawareness.</li>
            <li><strong>MS adaptation:</strong> Prioritised risks amplified by fatigue, cognitive load, motor challenges, and error recovery barriers.</li>
            <li><strong>Outcome:</strong> Threat mitigations were turned into the <strong>Inclusive Security Guidelines</strong> and prototype design decisions.</li>
          </ul>
        </div>
      </div>

      <!-- ARTEFACT LINKS  -->
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <h2 class="h5 mb-2">Artefacts and downloads</h2>
          <p class="text-muted mb-3">
            Diagrams and tables are available with download links on the Threat Model page.
          </p>

          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="threatmodel.php">
              Open Threat Model (diagrams + STRIDE/LINDDUN)
            </a>
            <a class="btn btn-outline-secondary btn-sm" href="guidelines.php">
              Open Guidelines (derived from findings)
            </a>
            <a class="btn btn-outline-secondary btn-sm" href="demo.php">
              Go to Demo prototype
            </a>
          </div>
        </div>
      </div>

      <!-- FULL DETAIL (accordion so it doesn't overwhelm) -->
      <div class="accordion mb-4" id="methodAccordion">

        <div class="accordion-item">
          <h2 class="accordion-header" id="headingFull">
            <button class="accordion-button collapsed" type="button"
                    data-bs-toggle="collapse" data-bs-target="#collapseFull"
                    aria-expanded="false" aria-controls="collapseFull">
              Read the full methodology
            </button>
          </h2>

          <div id="collapseFull" class="accordion-collapse collapse"
               aria-labelledby="headingFull" data-bs-parent="#methodAccordion">
            <div class="accordion-body">

              <section class="mb-4">
                <h3 class="h5">1) Approach</h3>
                <p>
                  Threat modelling was conducted for the <strong>Accessible Authentication &amp; Account Recovery</strong> prototype.
                  The scope was defined using a <strong>System Context Diagram</strong> (actors, trust boundaries, external dependencies),
                  then refined using a <strong>Level 1 Data Flow Diagram (DFD)</strong> showing processes, data stores, and key flows.
                </p>
                <p class="mb-0">
                  The analysis applied two complementary frameworks:
                </p>
                <ul>
                  <li><strong>STRIDE</strong> for security threats</li>
                  <li><strong>LINDDUN</strong> for privacy threats</li>
                </ul>
              </section>

              <section class="mb-4">
                <h3 class="h5">2) Why STRIDE + LINDDUN?</h3>

                <p>
                  <strong>STRIDE</strong> was selected because it provides a structured way to identify common threat categories
                  relevant to authentication and recovery systems (e.g., spoofing and phishing, denial of service/lockout, information disclosure,
                  privilege escalation). These are frequent risks in login and recovery journeys.
                </p>

                <p class="mb-0">
                  <strong>LINDDUN</strong> was selected to evaluate privacy-specific threats often introduced by recovery processes, including:
                </p>
                <ul>
                  <li><strong>Detectability / enumeration</strong> (revealing whether an account exists)</li>
                  <li><strong>Linkability / identifiability</strong> across channels or devices</li>
                  <li><strong>Disclosure</strong> via messages, notifications, logs, or UI</li>
                  <li><strong>Unawareness</strong> where users are not clearly informed what data is used and why</li>
                </ul>

                <p class="mb-0">
                  Combining them supports the project aim: balancing <strong>security + privacy</strong> while improving
                  <strong>accessibility and usability</strong>.
                </p>
              </section>

              <section class="mb-4">
                <h3 class="h5">3) Adaptation for MS-related barriers</h3>
                <p class="mb-0">
                  Threats and mitigations were prioritised through an inclusive lens to reflect challenges experienced by people with MS:
                </p>
                <ul>
                  <li><strong>Fatigue / cognitive fog:</strong> reduces tolerance for complex steps and increases risk of mistakes.</li>
                  <li><strong>Motor difficulties:</strong> makes time-limited codes and precision input more difficult.</li>
                  <li><strong>Error recovery barriers:</strong> unclear guidance and lockouts can prevent access.</li>
                  <li><strong>Phishing risk:</strong> confusing flows can increase vulnerability to spoofed pages/messages.</li>
                </ul>

                <p class="mb-0">
                  This influenced mitigation choice (e.g., clearer guidance, reduced code entry, alternative pathways, supportive error recovery).
                </p>
              </section>

              <section class="mb-4">
                <h3 class="h5">4) How the analysis was executed (Level 1)</h3>
                <p class="mb-2">
                  The DFD processes analysed were:
                </p>
                <ul>
                  <li><strong>P1 Registration</strong> — account creation and credential setup.</li>
                  <li><strong>P2 Login/Authentication</strong> — verification and MFA/passkey approval.</li>
                  <li><strong>P3 Account Recovery</strong> — recovery initiation, token delivery, reset completion.</li>
                  <li><strong>P4 Security &amp; Session Management</strong> — sessions, monitoring, lockout handling, user feedback.</li>
                </ul>

                <p class="mb-0">
                  STRIDE and LINDDUN were applied across these processes and their high-risk data flows. Each identified threat
                  was mapped to an actionable mitigation and traced into either guideline content or prototype behaviour.
                </p>
              </section>

              <section class="mb-0">
                <h3 class="h5">5) How the findings informed guidelines and prototype</h3>
                <p class="mb-0">
                  The outputs (diagrams + STRIDE/LINDDUN tables) informed the design guidelines and prototype decisions,
                  particularly around: reducing lockout spirals, providing clear recovery guidance, avoiding account enumeration,
                  reducing cognitive load, and supporting accessible authentication choices.
                </p>
              </section>

            </div>
          </div>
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
</body>
</html>
