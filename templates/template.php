<?php
/**
 * templates/template.php
 * Portfolio layout template.
 * Variables expected (already sanitised by caller):
 *   $name, $bio, $skills (array), $projects (array of assoc),
 *   $email, $github, $linkedin, $theme ('dark'|'light')
 */

$themeClass = ($theme === 'light') ? 'light' : '';
$accentColor = '#7c6af5';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($name); ?> — Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap" rel="stylesheet">
  <style>
    /* ── Embedded styles so the downloaded file is fully self-contained ── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: #0b0b12;
      color: #e8e8f0;
      min-height: 100vh;
    }
    body.light { background: #f5f4ff; color: #1a1830; }

    /* NAV */
    .pf-nav {
      position: sticky; top: 0;
      background: rgba(11,11,18,0.85);
      backdrop-filter: blur(16px);
      padding: 1rem 3rem;
      display: flex; align-items: center; justify-content: space-between;
      border-bottom: 1px solid rgba(255,255,255,0.06);
      z-index: 100;
    }
    body.light .pf-nav { background: rgba(245,244,255,0.88); border-color: rgba(91,77,224,0.12); }

    .pf-nav-logo {
      font-family: 'Syne', sans-serif; font-weight: 800;
      font-size: 1.1rem; letter-spacing: -0.02em;
    }
    .pf-nav-links { display: flex; gap: 1.8rem; list-style: none; }
    .pf-nav-links a {
      color: rgba(255,255,255,0.5); text-decoration: none;
      font-size: 0.85rem; font-weight: 500; transition: color .2s;
    }
    body.light .pf-nav-links a { color: #8880be; }
    .pf-nav-links a:hover { color: #7c6af5; }

    /* HERO */
    .pf-hero {
      padding: 7rem 3rem 5rem; position: relative; overflow: hidden;
    }
    .pf-hero::before {
      content: ''; position: absolute; top: -100px; right: -100px;
      width: 600px; height: 600px;
      background: radial-gradient(circle, rgba(124,106,245,.09) 0%, transparent 65%);
      border-radius: 50%;
    }
    .pf-hero::after {
      content: ''; position: absolute; bottom: -50px; left: -100px;
      width: 400px; height: 400px;
      background: radial-gradient(circle, rgba(245,100,169,.06) 0%, transparent 65%);
      border-radius: 50%;
    }
    .pf-hero-content { max-width: 860px; position: relative; z-index: 1; }

    .pf-badge {
      display: inline-flex; align-items: center; gap: 6px;
      background: rgba(124,106,245,.12); border: 1px solid rgba(124,106,245,.3);
      color: #a395f8; padding: 5px 14px; border-radius: 20px;
      font-size: .78rem; font-weight: 500; margin-bottom: 1.2rem;
    }
    body.light .pf-badge { background: rgba(91,77,224,.08); border-color: rgba(91,77,224,.2); color: #5b4de0; }

    .pf-hero-name {
      font-family: 'Syne', sans-serif;
      font-size: clamp(2.4rem, 6vw, 4.2rem);
      font-weight: 800; line-height: 1.05; letter-spacing: -.04em;
      margin-bottom: .9rem;
      background: linear-gradient(135deg, #ffffff 0%, rgba(255,255,255,.65) 100%);
      -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    }
    body.light .pf-hero-name {
      background: linear-gradient(135deg, #1a1830 0%, #5b4de0 100%);
      -webkit-background-clip: text; background-clip: text;
    }
    .pf-hero-bio {
      font-size: 1.05rem; color: rgba(255,255,255,.5);
      max-width: 620px; line-height: 1.75; margin-bottom: 2rem;
    }
    body.light .pf-hero-bio { color: #6b6690; }

    .pf-hero-cta { display: flex; gap: 1rem; flex-wrap: wrap; }
    .pf-btn {
      display: inline-flex; align-items: center; gap: 7px;
      padding: .75rem 1.5rem; border-radius: 10px;
      font-size: .88rem; font-weight: 500;
      text-decoration: none; transition: all .2s;
      font-family: 'DM Sans', sans-serif; cursor: pointer;
    }
    .pf-btn-primary {
      background: linear-gradient(135deg, #7c6af5, #f564a9); color: #fff;
      box-shadow: 0 4px 20px rgba(124,106,245,.35);
    }
    .pf-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(124,106,245,.5); }
    .pf-btn-outline {
      background: transparent; color: rgba(255,255,255,.7);
      border: 1px solid rgba(255,255,255,.15);
    }
    body.light .pf-btn-outline { color: #5b4de0; border-color: rgba(91,77,224,.25); }
    .pf-btn-outline:hover { border-color: #7c6af5; color: #7c6af5; }

    /* DIVIDER */
    .pf-divider { border: none; border-top: 1px solid rgba(255,255,255,.07); }
    body.light .pf-divider { border-color: rgba(91,77,224,.1); }

    /* SECTIONS */
    .pf-section { padding: 4rem 3rem; max-width: 1100px; margin: 0 auto; }
    .pf-section-label {
      font-size: .7rem; font-weight: 700; text-transform: uppercase;
      letter-spacing: .12em; color: #7c6af5; margin-bottom: .45rem;
    }
    .pf-section-title {
      font-family: 'Syne', sans-serif; font-size: 1.85rem;
      font-weight: 800; letter-spacing: -.02em; margin-bottom: 2rem;
    }

    /* SKILLS */
    .pf-skills-grid { display: flex; flex-wrap: wrap; gap: .75rem; }
    .pf-skill {
      background: rgba(124,106,245,.1); border: 1px solid rgba(124,106,245,.22);
      color: #a395f8; padding: 8px 18px; border-radius: 30px;
      font-size: .85rem; font-weight: 500; transition: all .2s;
    }
    body.light .pf-skill {
      background: rgba(91,77,224,.07); border-color: rgba(91,77,224,.18); color: #5b4de0;
    }
    .pf-skill:hover { background: rgba(124,106,245,.2); transform: translateY(-2px); }

    /* PROJECTS */
    .pf-projects-grid {
      display: grid; grid-template-columns: repeat(auto-fill, minmax(300px,1fr)); gap: 1.25rem;
    }
    .pf-project-card {
      background: rgba(255,255,255,.03); border: 1px solid rgba(255,255,255,.08);
      border-radius: 16px; padding: 1.5rem; transition: all .25s; position: relative; overflow: hidden;
    }
    body.light .pf-project-card {
      background: #ffffff; border-color: rgba(91,77,224,.1);
      box-shadow: 0 2px 20px rgba(91,77,224,.06);
    }
    .pf-project-card:hover {
      transform: translateY(-4px); border-color: rgba(124,106,245,.3);
      box-shadow: 0 12px 40px rgba(124,106,245,.12);
    }
    .pf-project-card::before {
      content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
      background: linear-gradient(90deg,#7c6af5,#f564a9); opacity: 0; transition: opacity .25s;
    }
    .pf-project-card:hover::before { opacity: 1; }

    .pf-project-num {
      font-family: 'Syne', sans-serif; font-size: .65rem; font-weight: 700;
      letter-spacing: .1em; color: #7c6af5; text-transform: uppercase; margin-bottom: .75rem;
    }
    .pf-project-name {
      font-family: 'Syne', sans-serif; font-weight: 700;
      font-size: 1.1rem; letter-spacing: -.01em; margin-bottom: .6rem;
    }
    .pf-project-desc {
      color: rgba(255,255,255,.45); font-size: .85rem;
      line-height: 1.65; margin-bottom: 1rem;
    }
    body.light .pf-project-desc { color: #8880be; }

    .pf-project-link-btn {
      display: inline-flex; align-items: center; gap: 5px;
      color: #7c6af5; font-size: .8rem; font-weight: 500;
      text-decoration: none; padding: 5px 12px; border-radius: 6px;
      background: rgba(124,106,245,.1); border: 1px solid rgba(124,106,245,.2); transition: all .2s;
    }
    .pf-project-link-btn:hover { background: rgba(124,106,245,.2); transform: translateX(2px); }

    /* CONTACT */
    .pf-contact-section {
      padding: 5rem 3rem;
      background: rgba(124,106,245,.04); border-top: 1px solid rgba(255,255,255,.05);
    }
    body.light .pf-contact-section {
      background: rgba(91,77,224,.04); border-color: rgba(91,77,224,.1);
    }
    .pf-contact-inner { max-width: 680px; margin: 0 auto; text-align: center; }
    .pf-contact-title {
      font-family: 'Syne', sans-serif; font-size: 2rem; font-weight: 800;
      letter-spacing: -.03em; margin-bottom: 1rem;
    }
    .pf-contact-desc {
      color: rgba(255,255,255,.45); font-size: .9rem; margin-bottom: 2rem; line-height: 1.7;
    }
    body.light .pf-contact-desc { color: #8880be; }

    .pf-contact-links { display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap; }
    .pf-contact-link {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 10px 20px; border-radius: 10px;
      background: rgba(124,106,245,.1); border: 1px solid rgba(124,106,245,.25);
      color: #a395f8; font-size: .85rem; font-weight: 500;
      text-decoration: none; transition: all .2s;
    }
    body.light .pf-contact-link {
      background: rgba(91,77,224,.07); border-color: rgba(91,77,224,.2); color: #5b4de0;
    }
    .pf-contact-link:hover { background: rgba(124,106,245,.2); transform: translateY(-2px); }

    /* FOOTER */
    .pf-footer {
      padding: 1.5rem 3rem; text-align: center;
      border-top: 1px solid rgba(255,255,255,.05);
      font-size: .78rem; color: rgba(255,255,255,.25);
    }
    body.light .pf-footer { border-color: rgba(91,77,224,.08); color: #b8b0d8; }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .pf-hero { padding: 4rem 1.5rem 3rem; }
      .pf-nav  { padding: 1rem 1.5rem; }
      .pf-nav-links { gap: 1rem; }
      .pf-section { padding: 3rem 1.5rem; }
      .pf-contact-section { padding: 3rem 1.5rem; }
      .pf-projects-grid { grid-template-columns: 1fr; }
    }

    /* Scroll animations */
    .fade-up {
      opacity: 0; transform: translateY(24px);
      transition: opacity .6s ease, transform .6s ease;
    }
    .fade-up.visible { opacity: 1; transform: translateY(0); }
  </style>
</head>
<body class="<?php echo $themeClass; ?>">

  <!-- NAV -->
  <nav class="pf-nav">
    <div class="pf-nav-logo"><?php echo htmlspecialchars($name); ?></div>
    <ul class="pf-nav-links">
      <?php if (!empty($bio)): ?>
        <li><a href="#about">About</a></li>
      <?php endif; ?>
      <?php if (!empty($skills)): ?>
        <li><a href="#skills">Skills</a></li>
      <?php endif; ?>
      <?php if (!empty($projects)): ?>
        <li><a href="#projects">Projects</a></li>
      <?php endif; ?>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>

  <!-- HERO -->
  <section class="pf-hero" id="hero">
    <div class="pf-hero-content">
      <div class="pf-badge">⚡ Open to Opportunities</div>
      <h1 class="pf-hero-name"><?php echo htmlspecialchars($name); ?></h1>
      <?php if (!empty($bio)): ?>
        <p class="pf-hero-bio"><?php echo nl2br(htmlspecialchars($bio)); ?></p>
      <?php endif; ?>
      <div class="pf-hero-cta">
        <a href="#contact" class="pf-btn pf-btn-primary">✉ Get In Touch</a>
        <?php if (!empty($github)): ?>
          <a href="<?php echo htmlspecialchars($github); ?>" class="pf-btn pf-btn-outline"
             target="_blank" rel="noopener">🐙 GitHub</a>
        <?php endif; ?>
        <?php if (!empty($linkedin)): ?>
          <a href="<?php echo htmlspecialchars($linkedin); ?>" class="pf-btn pf-btn-outline"
             target="_blank" rel="noopener">💼 LinkedIn</a>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <hr class="pf-divider">

  <!-- ABOUT (if bio present) -->
  <?php if (!empty($bio)): ?>
  <section id="about" class="pf-section fade-up">
    <div class="pf-section-label">// About Me</div>
    <div class="pf-section-title">Who I Am</div>
    <p style="color:rgba(255,255,255,.55); font-size:1rem; line-height:1.8; max-width:720px;">
      <?php echo nl2br(htmlspecialchars($bio)); ?>
    </p>
  </section>
  <hr class="pf-divider">
  <?php endif; ?>

  <!-- SKILLS -->
  <?php if (!empty($skills)): ?>
  <section id="skills" class="pf-section fade-up">
    <div class="pf-section-label">// What I Know</div>
    <div class="pf-section-title">Skills &amp; Technologies</div>
    <div class="pf-skills-grid">
      <?php foreach ($skills as $skill): ?>
        <?php if (trim($skill) !== ''): ?>
          <span class="pf-skill"><?php echo htmlspecialchars(trim($skill)); ?></span>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </section>
  <hr class="pf-divider">
  <?php endif; ?>

  <!-- PROJECTS -->
  <?php if (!empty($projects)): ?>
  <section id="projects" class="pf-section fade-up">
    <div class="pf-section-label">// What I've Built</div>
    <div class="pf-section-title">Featured Projects</div>
    <div class="pf-projects-grid">
      <?php foreach ($projects as $index => $project): ?>
        <?php if (empty($project['title'])) continue; ?>
        <div class="pf-project-card">
          <div class="pf-project-num">Project <?php echo str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?></div>
          <div class="pf-project-name"><?php echo htmlspecialchars($project['title']); ?></div>
          <?php if (!empty($project['desc'])): ?>
            <div class="pf-project-desc"><?php echo nl2br(htmlspecialchars($project['desc'])); ?></div>
          <?php endif; ?>
          <?php if (!empty($project['link'])): ?>
            <a href="<?php echo htmlspecialchars($project['link']); ?>"
               class="pf-project-link-btn" target="_blank" rel="noopener">
              🔗 View Project →
            </a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <hr class="pf-divider">
  <?php endif; ?>

  <!-- CONTACT -->
  <section id="contact" class="pf-contact-section fade-up">
    <div class="pf-contact-inner">
      <div class="pf-section-label" style="text-align:center">// Let's Connect</div>
      <h2 class="pf-contact-title">Get In Touch</h2>
      <p class="pf-contact-desc">
        Have a project in mind or just want to say hello?<br>
        My inbox is always open — I'd love to hear from you.
      </p>
      <div class="pf-contact-links">
        <?php if (!empty($email)): ?>
          <a href="mailto:<?php echo htmlspecialchars($email); ?>" class="pf-contact-link">
            📧 <?php echo htmlspecialchars($email); ?>
          </a>
        <?php endif; ?>
        <?php if (!empty($github)): ?>
          <a href="<?php echo htmlspecialchars($github); ?>" class="pf-contact-link"
             target="_blank" rel="noopener">🐙 GitHub</a>
        <?php endif; ?>
        <?php if (!empty($linkedin)): ?>
          <a href="<?php echo htmlspecialchars($linkedin); ?>" class="pf-contact-link"
             target="_blank" rel="noopener">💼 LinkedIn</a>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="pf-footer">
    <p>Built with ✦ Digital Portfolio Builder &nbsp;·&nbsp;
       <?php echo htmlspecialchars($name); ?> &copy; <?php echo date('Y'); ?></p>
  </footer>

  <script>
    /* Scroll-triggered fade animations */
    (function () {
      var els = document.querySelectorAll('.fade-up');
      if (!('IntersectionObserver' in window)) {
        els.forEach(function(el){ el.classList.add('visible'); });
        return;
      }
      var io = new IntersectionObserver(function(entries) {
        entries.forEach(function(e) {
          if (e.isIntersecting) {
            e.target.classList.add('visible');
            io.unobserve(e.target);
          }
        });
      }, { threshold: 0.12 });
      els.forEach(function(el){ io.observe(el); });
    })();
  </script>
</body>
</html>
