/* ===== Digital Portfolio Builder - script.js ===== */
/* Handles: Live preview, theme switching, form interactions */

(function () {
  'use strict';

  // ──────────────────────────────────────────────
  // 1. STATE
  // ──────────────────────────────────────────────
  let currentTheme = 'dark';

  // ──────────────────────────────────────────────
  // 2. UTILITY: get value safely
  // ──────────────────────────────────────────────
  function val(id) {
    const el = document.getElementById(id);
    return el ? el.value.trim() : '';
  }

  function escHtml(str) {
    const d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
  }

  // ──────────────────────────────────────────────
  // 3. LIVE PREVIEW UPDATER
  // ──────────────────────────────────────────────
  function updatePreview() {
    const name    = val('name');
    const bio     = val('bio');
    const skills  = val('skills');
    const email   = val('email');
    const github  = val('github');
    const linkedin= val('linkedin');

    // Collect projects
    const projects = [];
    const entries = document.querySelectorAll('.project-entry');
    entries.forEach(entry => {
      const t = entry.querySelector('.proj-title');
      const d = entry.querySelector('.proj-desc');
      const l = entry.querySelector('.proj-link');
      if (t && (t.value.trim() || (d && d.value.trim()))) {
        projects.push({
          title: t.value.trim(),
          desc:  d ? d.value.trim() : '',
          link:  l ? l.value.trim() : ''
        });
      }
    });

    const preview = document.getElementById('portfolioPreview');
    if (!preview) return;

    // If no data at all, show empty state
    if (!name && !bio && !skills && projects.length === 0) {
      preview.innerHTML = buildEmptyState();
      applyThemeToPreview();
      return;
    }

    let html = '';

    // Browser chrome
    html += `
      <div class="preview-browser-bar">
        <div class="browser-dots">
          <span class="browser-dot"></span>
          <span class="browser-dot"></span>
          <span class="browser-dot"></span>
        </div>
        <div class="browser-url">${escHtml(name ? name.toLowerCase().replace(/\s+/g,'-') + '.dev' : 'yourportfolio.dev')}</div>
      </div>`;

    // Hero
    html += `<div class="pv-hero">
      <div class="pv-hero-badge">⚡ Open to Work</div>
      <div class="pv-name">${name ? escHtml(name) : '<span style="opacity:.3">Your Name</span>'}</div>
      <div class="pv-tagline">${bio ? escHtml(bio) : '<span style="opacity:.3">Your bio will appear here...</span>'}</div>
    </div>`;

    // Skills
    if (skills) {
      const skillList = skills.split(',').map(s => s.trim()).filter(Boolean);
      if (skillList.length > 0) {
        html += `<div class="pv-section">
          <div class="pv-section-title">Skills</div>
          <div class="pv-skills">
            ${skillList.map(s => `<span class="pv-skill-badge">${escHtml(s)}</span>`).join('')}
          </div>
        </div>`;
      }
    }

    // Projects
    if (projects.length > 0) {
      html += `<div class="pv-section">
        <div class="pv-section-title">Projects</div>
        <div class="pv-projects">
          ${projects.map(p => `
            <div class="pv-project-card">
              <div class="pv-project-title">${escHtml(p.title) || '<em style="opacity:.4">Untitled</em>'}</div>
              ${p.desc ? `<div class="pv-project-desc">${escHtml(p.desc)}</div>` : ''}
              ${p.link ? `<div class="pv-project-link">🔗 ${escHtml(p.link)}</div>` : ''}
            </div>`).join('')}
        </div>
      </div>`;
    }

    // Contact
    if (email || github || linkedin) {
      html += `<div class="pv-section">
        <div class="pv-section-title">Contact</div>
        <div class="pv-contact">
          ${email    ? `<span class="pv-contact-item">📧 <a href="mailto:${escHtml(email)}">${escHtml(email)}</a></span>` : ''}
          ${github   ? `<span class="pv-contact-item">🐙 <a href="${escHtml(github)}" target="_blank">GitHub</a></span>` : ''}
          ${linkedin ? `<span class="pv-contact-item">💼 <a href="${escHtml(linkedin)}" target="_blank">LinkedIn</a></span>` : ''}
        </div>
      </div>`;
    }

    preview.innerHTML = html;
    applyThemeToPreview();
    updateProgress();
  }

  // ──────────────────────────────────────────────
  // 4. EMPTY STATE
  // ──────────────────────────────────────────────
  function buildEmptyState() {
    return `
      <div class="preview-browser-bar">
        <div class="browser-dots">
          <span class="browser-dot"></span>
          <span class="browser-dot"></span>
          <span class="browser-dot"></span>
        </div>
        <div class="browser-url">yourportfolio.dev</div>
      </div>
      <div class="pv-empty">
        <div class="empty-icon">✦</div>
        <p>Start filling the form to see your portfolio come alive</p>
      </div>`;
  }

  // ──────────────────────────────────────────────
  // 5. THEME SWITCHING
  // ──────────────────────────────────────────────
  function setTheme(theme) {
    currentTheme = theme;
    document.documentElement.setAttribute('data-theme', theme === 'light' ? 'light' : '');

    // Update toggle buttons
    document.querySelectorAll('.theme-btn').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.theme === theme);
    });

    // Update hidden input
    const input = document.getElementById('themeInput');
    if (input) input.value = theme;

    // Apply to preview
    applyThemeToPreview();
  }

  function applyThemeToPreview() {
    const preview = document.getElementById('portfolioPreview');
    if (!preview) return;
    if (currentTheme === 'light') {
      preview.classList.add('theme-light');
    } else {
      preview.classList.remove('theme-light');
    }
  }

  // ──────────────────────────────────────────────
  // 6. PROGRESS INDICATOR
  // ──────────────────────────────────────────────
  function updateProgress() {
    const fields = ['name', 'bio', 'skills', 'email'];
    let filled = 0;
    fields.forEach(id => { if (val(id)) filled++; });

    // Add project contribution
    const entries = document.querySelectorAll('.project-entry');
    let projFilled = 0;
    entries.forEach(entry => {
      const t = entry.querySelector('.proj-title');
      if (t && t.value.trim()) projFilled++;
    });
    if (projFilled > 0) filled++;

    const pct = Math.round((filled / (fields.length + 1)) * 100);
    const bar = document.querySelector('.progress-fill');
    if (bar) bar.style.width = pct + '%';
  }

  // ──────────────────────────────────────────────
  // 7. PROJECT ENTRIES (Add / Remove)
  // ──────────────────────────────────────────────
  let projectCount = 3; // already 3 in form

  function addProject() {
    projectCount++;
    const container = document.getElementById('projectsContainer');
    if (!container) return;

    const div = document.createElement('div');
    div.className = 'project-entry';
    div.dataset.index = projectCount;
    div.innerHTML = `
      <div class="project-entry-header">
        <span>Project ${projectCount}</span>
        <button type="button" class="btn btn-sm btn-danger remove-project-btn" onclick="removeProject(this)">✕ Remove</button>
      </div>
      <input type="text" name="project_title[]" class="proj-title" placeholder="Project title" oninput="liveUpdate()">
      <textarea name="project_desc[]" class="proj-desc" placeholder="Short description..." rows="2" oninput="liveUpdate()"></textarea>
      <input type="url" name="project_link[]" class="proj-link" placeholder="https://github.com/yourproject" oninput="liveUpdate()">
    `;
    container.appendChild(div);

    // Animate in
    div.style.opacity = '0';
    div.style.transform = 'translateY(10px)';
    setTimeout(() => {
      div.style.transition = 'all 0.25s ease';
      div.style.opacity = '1';
      div.style.transform = 'translateY(0)';
    }, 10);

    showToast('➕ Project added');
  }

  function removeProject(btn) {
    const entry = btn.closest('.project-entry');
    if (!entry) return;

    // Don't remove if it's the last one
    const all = document.querySelectorAll('.project-entry');
    if (all.length <= 1) {
      showToast('⚠️ Keep at least one project');
      return;
    }

    entry.style.transition = 'all 0.2s ease';
    entry.style.opacity = '0';
    entry.style.transform = 'translateX(-10px)';
    setTimeout(() => {
      entry.remove();
      updatePreview();
    }, 200);
  }

  // ──────────────────────────────────────────────
  // 8. TOAST NOTIFICATION
  // ──────────────────────────────────────────────
  function showToast(message) {
    let toast = document.getElementById('toastEl');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'toastEl';
      toast.className = 'toast';
      document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.classList.add('show');
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => toast.classList.remove('show'), 2500);
  }

  // ──────────────────────────────────────────────
  // 9. CHARACTER COUNTER
  // ──────────────────────────────────────────────
  function setupCharCounter(inputId, counterId, max) {
    const input = document.getElementById(inputId);
    const counter = document.getElementById(counterId);
    if (!input || !counter) return;

    input.addEventListener('input', () => {
      const len = input.value.length;
      counter.textContent = `${len}/${max}`;
      counter.style.color = len > max * 0.9 ? '#f564a9' : '';
    });
  }

  // ──────────────────────────────────────────────
  // 10. FORM VALIDATION BEFORE SUBMIT
  // ──────────────────────────────────────────────
  function validateForm() {
    const name = val('name');
    const email = val('email');

    if (!name) {
      showToast('⚠️ Please enter your full name');
      document.getElementById('name').focus();
      return false;
    }

    if (!email) {
      showToast('⚠️ Please enter your contact email');
      document.getElementById('email').focus();
      return false;
    }

    // Basic email check
    if (!/\S+@\S+\.\S+/.test(email)) {
      showToast('⚠️ Please enter a valid email address');
      document.getElementById('email').focus();
      return false;
    }

    return true;
  }

  // ──────────────────────────────────────────────
  // 11. GLOBAL EXPOSURE
  // ──────────────────────────────────────────────
  window.liveUpdate    = updatePreview;
  window.setTheme      = setTheme;
  window.addProject    = addProject;
  window.removeProject = removeProject;
  window.showToast     = showToast;
  window.validateForm  = validateForm;

  // ──────────────────────────────────────────────
  // 12. INIT
  // ──────────────────────────────────────────────
  document.addEventListener('DOMContentLoaded', function () {

    // Setup live preview triggers
    document.querySelectorAll('input, textarea').forEach(el => {
      el.addEventListener('input', updatePreview);
    });

    // Theme buttons
    document.querySelectorAll('.theme-btn').forEach(btn => {
      btn.addEventListener('click', () => setTheme(btn.dataset.theme));
    });

    // Form submit validation
    const form = document.getElementById('portfolioForm');
    if (form) {
      form.addEventListener('submit', function (e) {
        if (!validateForm()) e.preventDefault();
      });
    }

    // Char counters
    setupCharCounter('bio', 'bioCount', 300);

    // Initial render
    updatePreview();
    setTheme('dark');

    // Subtle entrance animations
    document.querySelectorAll('.form-section').forEach((el, i) => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(12px)';
      setTimeout(() => {
        el.style.transition = 'all 0.35s ease';
        el.style.opacity = '1';
        el.style.transform = 'translateY(0)';
      }, 80 + i * 60);
    });
  });

})();
