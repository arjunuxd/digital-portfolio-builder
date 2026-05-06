<?php
/**
 * Digital Portfolio Builder
 * index.php — Main builder page: form + live preview
 */
?>
<!DOCTYPE html>
<html lang="en" data-theme="">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Digital Portfolio Builder</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

  <!-- ===== APP HEADER ===== -->
  <header class="app-header">
    <div class="app-logo">
      <div class="logo-icon">✦</div>
      Portfolio Builder
    </div>

    <div class="header-actions">
      <!-- Theme Toggle -->
      <div class="theme-toggle" role="group" aria-label="Theme selection">
        <button class="theme-btn active" data-theme="dark" title="Dark theme">🌙 Dark</button>
        <button class="theme-btn"        data-theme="light" title="Light theme">☀️ Light</button>
      </div>
    </div>
  </header>

  <!-- ===== MAIN LAYOUT: Form + Preview ===== -->
  <div class="builder-layout">

    <!-- ─── LEFT PANEL: Input Form ─── -->
    <aside class="form-panel">

      <div class="form-header">
        <h2>✦ Build Your Portfolio</h2>
        <p>Fill in the details — preview updates live →</p>
        <div class="progress-bar">
          <div class="progress-fill" id="progressFill"></div>
        </div>
      </div>

      <form id="portfolioForm" method="POST" action="generate.php" onsubmit="return validateForm()">

        <!-- Hidden theme field -->
        <input type="hidden" name="theme" id="themeInput" value="dark">

        <div class="form-body">

          <!-- ── SECTION: Personal Info ── -->
          <div class="form-section">
            <div class="section-label">👤 Personal Info</div>
            <div class="section-fields">
              <div class="field-group">
                <label for="name">Full Name <span style="color:#f564a9">*</span></label>
                <input type="text" id="name" name="name" placeholder="e.g. Alex Johnson"
                       maxlength="60" oninput="liveUpdate()" required>
              </div>
              <div class="field-group">
                <label for="bio">Bio / About Me</label>
                <textarea id="bio" name="bio" placeholder="A short intro about yourself, your passion, and what you do..."
                          maxlength="300" oninput="liveUpdate()"></textarea>
                <div class="char-count"><span id="bioCount">0/300</span></div>
              </div>
            </div>
          </div>

          <!-- ── SECTION: Skills ── -->
          <div class="form-section">
            <div class="section-label">🛠 Skills</div>
            <div class="section-fields">
              <div class="field-group">
                <label for="skills">Skills <span style="color:var(--text-muted);font-weight:400">(comma-separated)</span></label>
                <input type="text" id="skills" name="skills"
                       placeholder="PHP, JavaScript, MySQL, HTML, CSS, React"
                       oninput="liveUpdate()">
              </div>
            </div>
          </div>

          <!-- ── SECTION: Projects ── -->
          <div class="form-section">
            <div class="section-label">🚀 Projects</div>
            <div class="section-fields">
              <div id="projectsContainer">

                <!-- Project 1 -->
                <div class="project-entry" data-index="1">
                  <div class="project-entry-header">
                    <span>Project 1</span>
                    <button type="button" class="btn btn-sm btn-danger remove-project-btn"
                            onclick="removeProject(this)">✕ Remove</button>
                  </div>
                  <input type="text" name="project_title[]" class="proj-title"
                         placeholder="Project title" oninput="liveUpdate()">
                  <textarea name="project_desc[]" class="proj-desc"
                            placeholder="Short description..." rows="2" oninput="liveUpdate()"></textarea>
                  <input type="url" name="project_link[]" class="proj-link"
                         placeholder="https://github.com/yourproject" oninput="liveUpdate()">
                </div>

                <!-- Project 2 -->
                <div class="project-entry" data-index="2" style="margin-top:0.7rem">
                  <div class="project-entry-header">
                    <span>Project 2</span>
                    <button type="button" class="btn btn-sm btn-danger remove-project-btn"
                            onclick="removeProject(this)">✕ Remove</button>
                  </div>
                  <input type="text" name="project_title[]" class="proj-title"
                         placeholder="Project title" oninput="liveUpdate()">
                  <textarea name="project_desc[]" class="proj-desc"
                            placeholder="Short description..." rows="2" oninput="liveUpdate()"></textarea>
                  <input type="url" name="project_link[]" class="proj-link"
                         placeholder="https://github.com/yourproject" oninput="liveUpdate()">
                </div>

                <!-- Project 3 -->
                <div class="project-entry" data-index="3" style="margin-top:0.7rem">
                  <div class="project-entry-header">
                    <span>Project 3</span>
                    <button type="button" class="btn btn-sm btn-danger remove-project-btn"
                            onclick="removeProject(this)">✕ Remove</button>
                  </div>
                  <input type="text" name="project_title[]" class="proj-title"
                         placeholder="Project title" oninput="liveUpdate()">
                  <textarea name="project_desc[]" class="proj-desc"
                            placeholder="Short description..." rows="2" oninput="liveUpdate()"></textarea>
                  <input type="url" name="project_link[]" class="proj-link"
                         placeholder="https://github.com/yourproject" oninput="liveUpdate()">
                </div>

              </div><!-- /projectsContainer -->

              <button type="button" class="btn btn-secondary btn-sm"
                      onclick="addProject()" style="margin-top:0.7rem; width:100%">
                ＋ Add Another Project
              </button>
            </div>
          </div>

          <!-- ── SECTION: Contact & Social ── -->
          <div class="form-section">
            <div class="section-label">📬 Contact &amp; Social</div>
            <div class="section-fields">
              <div class="field-group">
                <label for="email">Email Address <span style="color:#f564a9">*</span></label>
                <input type="email" id="email" name="email"
                       placeholder="you@example.com" oninput="liveUpdate()" required>
              </div>
              <div class="field-group">
                <label for="github">GitHub URL <span style="color:var(--text-muted);font-weight:400">(optional)</span></label>
                <input type="url" id="github" name="github"
                       placeholder="https://github.com/yourusername" oninput="liveUpdate()">
              </div>
              <div class="field-group">
                <label for="linkedin">LinkedIn URL <span style="color:var(--text-muted);font-weight:400">(optional)</span></label>
                <input type="url" id="linkedin" name="linkedin"
                       placeholder="https://linkedin.com/in/yourprofile" oninput="liveUpdate()">
              </div>
            </div>
          </div>

        </div><!-- /form-body -->

        <!-- ── FORM FOOTER: Action Buttons ── -->
        <div class="form-footer">
          <button type="submit" class="btn btn-primary">
            ✦ Generate My Portfolio
          </button>
          <button type="button" class="btn btn-secondary" onclick="resetForm()">
            ↺ Reset Form
          </button>
        </div>

      </form>
    </aside>

    <!-- ─── RIGHT PANEL: Live Preview ─── -->
    <main class="preview-panel">

      <div class="preview-header">
        <div class="preview-title">
          Live Preview
          <span class="preview-live-badge">● LIVE</span>
        </div>
        <span style="font-size:0.78rem; color:var(--text-muted)">Updates as you type</span>
      </div>

      <div class="preview-wrapper">
        <div class="portfolio-preview" id="portfolioPreview">
          <!-- Populated by script.js -->
        </div>
      </div>

    </main>

  </div><!-- /builder-layout -->

  <script src="assets/script.js"></script>
  <script>
    // Reset form helper
    function resetForm() {
      if (!confirm('Reset all fields? This cannot be undone.')) return;
      document.getElementById('portfolioForm').reset();
      liveUpdate();
      showToast('↺ Form cleared');
    }
  </script>

</body>
</html>
