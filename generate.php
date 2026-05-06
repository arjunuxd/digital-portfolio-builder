<?php
/**
 * Digital Portfolio Builder
 * generate.php — Receives POST data, renders the portfolio and a success/preview page.
 */

// ── 1. Only accept POST ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ── 2. Sanitise inputs ───────────────────────────────────────────────────────
function clean(string $val): string {
    return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
}

$name     = clean($_POST['name']     ?? '');
$bio      = trim($_POST['bio']       ?? '');
$skillsRaw= trim($_POST['skills']    ?? '');
$email    = clean($_POST['email']    ?? '');
$github   = clean($_POST['github']   ?? '');
$linkedin = clean($_POST['linkedin'] ?? '');
$theme    = in_array($_POST['theme'] ?? '', ['dark', 'light']) ? $_POST['theme'] : 'dark';

// Skills → array
$skills = array_filter(array_map('trim', explode(',', $skillsRaw)));

// Projects — arrays from form
$rawTitles = $_POST['project_title'] ?? [];
$rawDescs  = $_POST['project_desc']  ?? [];
$rawLinks  = $_POST['project_link']  ?? [];

$projects = [];
foreach ($rawTitles as $i => $title) {
    $t = trim($title);
    $d = trim($rawDescs[$i]  ?? '');
    $l = trim($rawLinks[$i]  ?? '');
    if ($t !== '' || $d !== '') {   // keep if at least a title or desc
        $projects[] = [
            'title' => $t,
            'desc'  => $d,
            'link'  => $l,
        ];
    }
}

// ── 3. Validate minimum requirements ────────────────────────────────────────
if ($name === '' || $email === '') {
    header('Location: index.php?error=missing_fields');
    exit;
}

// ── 4. Generate the portfolio HTML string ────────────────────────────────────
ob_start();
include __DIR__ . '/templates/template.php';
$portfolioHtml = ob_get_clean();

// ── 5. Store in session so download.php can serve it ─────────────────────────
session_start();
$_SESSION['portfolio_html'] = $portfolioHtml;
$_SESSION['portfolio_name'] = $name;

// ── 6. Render the success / preview page ─────────────────────────────────────
$themeAttr = $theme === 'light' ? 'light' : '';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo $themeAttr; ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio Generated — Digital Portfolio Builder</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
  <style>
    /* ── Iframe preview wrapper ── */
    .portfolio-iframe-wrap {
      border-radius: 16px;
      overflow: hidden;
      border: 1px solid var(--border);
      box-shadow: var(--shadow);
      background: #0b0b12;
      margin-top: 2rem;
    }
    .iframe-bar {
      background: var(--surface2);
      padding: 0.6rem 1rem;
      display: flex;
      align-items: center;
      gap: 8px;
      border-bottom: 1px solid var(--border);
    }
    .iframe-dots { display: flex; gap: 5px; }
    .iframe-dot  { width: 9px; height: 9px; border-radius: 50%; }
    .iframe-dot:nth-child(1) { background: #ff5f57; }
    .iframe-dot:nth-child(2) { background: #ffbc2e; }
    .iframe-dot:nth-child(3) { background: #28c840; }
    .iframe-label {
      font-size: 0.75rem; color: var(--text-muted);
      flex: 1; text-align: center;
    }
    .portfolio-iframe {
      width: 100%; border: none;
      height: 620px; display: block;
    }

    /* Stats row */
    .stats-row {
      display: flex; gap: 1rem; flex-wrap: wrap; margin: 1.5rem 0 0;
    }
    .stat-chip {
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 30px;
      padding: 5px 14px;
      font-size: 0.78rem;
      color: var(--text-muted);
      display: flex; align-items: center; gap: 5px;
    }
    .stat-chip span { color: var(--accent); font-weight: 600; }

    /* Page wrapper */
    .gen-page {
      background: var(--bg);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .gen-main {
      flex: 1;
      max-width: 960px;
      margin: 0 auto;
      padding: 3rem 2rem 4rem;
      width: 100%;
    }

    .gen-badge {
      display: inline-flex; align-items: center; gap: 6px;
      background: rgba(74,222,128,0.12); border: 1px solid rgba(74,222,128,0.3);
      color: #4ade80; padding: 4px 12px; border-radius: 20px;
      font-size: 0.75rem; font-weight: 600; letter-spacing: .04em;
      margin-bottom: 1rem;
    }
    .gen-heading {
      font-family: 'Syne', sans-serif;
      font-size: 2.2rem; font-weight: 800;
      letter-spacing: -.03em; line-height: 1.1;
      margin-bottom: .6rem;
    }
    .gen-sub {
      color: var(--text-muted); font-size: .9rem;
      line-height: 1.6; max-width: 500px; margin-bottom: 1.5rem;
    }

    .action-bar {
      display: flex; gap: .75rem; flex-wrap: wrap;
    }
    .action-bar .btn { padding: .7rem 1.4rem; font-size: .88rem; }
  </style>
</head>
<body>

<!-- Header -->
<header class="app-header">
  <div class="app-logo">
    <div class="logo-icon">✦</div>
    Portfolio Builder
  </div>
  <div class="header-actions">
    <a href="index.php" class="btn btn-secondary btn-sm">← Back to Builder</a>
  </div>
</header>

<div class="gen-page">
<main class="gen-main">

  <!-- Status -->
  <div class="gen-badge">✓ Portfolio Generated Successfully</div>
  <h1 class="gen-heading">Looking great, <?php echo htmlspecialchars($name); ?>! 🎉</h1>
  <p class="gen-sub">
    Your portfolio is ready. Preview it below, then download the HTML file to host it anywhere.
  </p>

  <!-- Quick stats -->
  <div class="stats-row">
    <div class="stat-chip">🛠 <span><?php echo count($skills); ?></span> skills</div>
    <div class="stat-chip">🚀 <span><?php echo count($projects); ?></span> projects</div>
    <div class="stat-chip">🎨 Theme: <span><?php echo ucfirst($theme); ?></span></div>
    <div class="stat-chip">📄 Self-contained HTML</div>
  </div>

  <!-- Action Buttons -->
  <div class="action-bar" style="margin-top:1.5rem">
    <a href="download.php" class="btn btn-primary">
      ⬇ Download Portfolio.html
    </a>
    <a href="index.php" class="btn btn-secondary">
      ✦ Edit &amp; Rebuild
    </a>
    <button class="btn btn-secondary" onclick="document.getElementById('previewFrame').requestFullscreen()">
      ⛶ Fullscreen Preview
    </button>
  </div>

  <!-- Iframe preview of the actual generated portfolio -->
  <div class="portfolio-iframe-wrap">
    <div class="iframe-bar">
      <div class="iframe-dots">
        <span class="iframe-dot"></span>
        <span class="iframe-dot"></span>
        <span class="iframe-dot"></span>
      </div>
      <div class="iframe-label">
        <?php echo strtolower(str_replace(' ', '-', $name)); ?>.html — Live Preview
      </div>
    </div>
    <!-- Write portfolio HTML into iframe via srcdoc -->
    <iframe id="previewFrame"
            class="portfolio-iframe"
            srcdoc="<?php echo htmlspecialchars($portfolioHtml, ENT_QUOTES, 'UTF-8'); ?>"
            title="Portfolio Preview"
            sandbox="allow-same-origin allow-scripts">
    </iframe>
  </div>

</main>
</div><!-- /gen-page -->

</body>
</html>
