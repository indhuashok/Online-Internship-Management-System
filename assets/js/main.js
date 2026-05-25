/**
 * InternPortal – Main JavaScript
 * Handles: Navbar scroll, sidebar, password toggle,
 *          form validation, charts, animations
 */

/* ─── Navbar Scroll Effect ───────────────────── */
const navbar = document.getElementById('mainNavbar');
if (navbar) {
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 20);
  });
}

/* ─── Sidebar Toggle (Dashboard) ────────────── */
const sidebarToggle  = document.getElementById('sidebarToggle');
const dashSidebar    = document.getElementById('dashSidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');

if (sidebarToggle && dashSidebar) {
  sidebarToggle.addEventListener('click', () => {
    dashSidebar.classList.toggle('open');
    sidebarOverlay.classList.toggle('active');
  });
  sidebarOverlay && sidebarOverlay.addEventListener('click', () => {
    dashSidebar.classList.remove('open');
    sidebarOverlay.classList.remove('active');
  });
}

/* ─── Password Toggle ────────────────────────── */
document.querySelectorAll('.password-toggle').forEach(btn => {
  btn.addEventListener('click', () => {
    const input = btn.closest('.password-field').querySelector('input');
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
      input.type = 'text';
      icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
      input.type = 'password';
      icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
  });
});

/* ─── Auth Tab Switching ─────────────────────── */
const authTabBtns = document.querySelectorAll('.auth-tab-btn');
const authForms   = document.querySelectorAll('.auth-form-panel');
authTabBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    authTabBtns.forEach(b => b.classList.remove('active'));
    authForms.forEach(f => f.classList.remove('active'));
    btn.classList.add('active');
    const target = document.getElementById(btn.dataset.target);
    if (target) target.classList.add('active');
  });
});

// Auto-switch to register tab if #register is in URL
if (window.location.hash === '#register') {
  const regBtn = document.querySelector('[data-target="registerForm"]');
  if (regBtn) regBtn.click();
}

/* ─── Client-side Form Validation ───────────── */
(function () {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();

/* ─── File Upload Area (drag & drop) ─────────── */
document.querySelectorAll('.upload-area').forEach(area => {
  const input = area.querySelector('input[type="file"]');
  area.addEventListener('click', () => input && input.click());
  area.addEventListener('dragover', e => { e.preventDefault(); area.classList.add('drag-over'); });
  area.addEventListener('dragleave', () => area.classList.remove('drag-over'));
  area.addEventListener('drop', e => {
    e.preventDefault();
    area.classList.remove('drag-over');
    if (input && e.dataTransfer.files.length) {
      input.files = e.dataTransfer.files;
      const label = area.querySelector('.upload-filename');
      if (label) label.textContent = e.dataTransfer.files[0].name;
    }
  });
  if (input) {
    input.addEventListener('change', () => {
      const label = area.querySelector('.upload-filename');
      if (label && input.files.length) label.textContent = input.files[0].name;
    });
  }
});

/* ─── Internships Search & Filter ───────────── */
const searchInput  = document.getElementById('internshipSearch');
const locationSel  = document.getElementById('filterLocation');
const durationSel  = document.getElementById('filterDuration');
const cards        = document.querySelectorAll('.internship-card-wrapper');

function filterCards() {
  const q   = (searchInput ? searchInput.value.toLowerCase() : '');
  const loc = (locationSel ? locationSel.value.toLowerCase() : '');
  const dur = (durationSel ? durationSel.value.toLowerCase() : '');
  let shown = 0;
  cards.forEach(card => {
    const text = card.textContent.toLowerCase();
    const cardLoc = card.dataset.location ? card.dataset.location.toLowerCase() : '';
    const cardDur = card.dataset.duration ? card.dataset.duration.toLowerCase() : '';
    const matchQ   = !q   || text.includes(q);
    const matchLoc = !loc || cardLoc.includes(loc);
    const matchDur = !dur || cardDur.includes(dur);
    const visible  = matchQ && matchLoc && matchDur;
    card.style.display = visible ? '' : 'none';
    if (visible) shown++;
  });
  const noResults = document.getElementById('noResultsMsg');
  if (noResults) noResults.style.display = shown === 0 ? 'block' : 'none';
}

if (searchInput) searchInput.addEventListener('input', filterCards);
if (locationSel) locationSel.addEventListener('change', filterCards);
if (durationSel) durationSel.addEventListener('change', filterCards);

/* ─── Sidebar Admin Tabs ─────────────────────── */
document.querySelectorAll('[data-admin-tab]').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    const tab = link.dataset.adminTab;
    document.querySelectorAll('.admin-tab-content').forEach(t => t.classList.add('d-none'));
    document.querySelectorAll('[data-admin-tab]').forEach(l => l.classList.remove('active'));
    link.classList.add('active');
    const panel = document.getElementById('tab-' + tab);
    if (panel) panel.classList.remove('d-none');
  });
});

/* ─── Student Dashboard Tabs ─────────────────── */
document.querySelectorAll('[data-dash-tab]').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    const tab = link.dataset.dashTab;
    document.querySelectorAll('.dash-tab-content').forEach(t => t.classList.add('d-none'));
    document.querySelectorAll('[data-dash-tab]').forEach(l => l.classList.remove('active'));
    link.classList.add('active');
    const panel = document.getElementById('dtab-' + tab);
    if (panel) panel.classList.remove('d-none');
  });
});

/* ─── Chart.js Initialisation ────────────────── */
function initStudentChart() {
  const ctx = document.getElementById('studentAppChart');
  if (!ctx) return;
  const labels = ctx.dataset.labels ? JSON.parse(ctx.dataset.labels) : ['Applied','Under Review','Selected','Rejected'];
  const values = ctx.dataset.values ? JSON.parse(ctx.dataset.values) : [0,0,0,0];
  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels,
      datasets: [{
        data: values,
        backgroundColor: ['#f59e0b','#3b82f6','#10b981','#ef4444'],
        borderWidth: 3,
        borderColor: '#ffffff',
        hoverOffset: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '72%',
      plugins: {
        legend: { position: 'bottom', labels: { padding: 16, font: { family: 'Inter', size: 13, weight: '600' } } }
      }
    }
  });
}

/**
 * Reusable bar chart builder (avoids duplicate-ID issues between tabs)
 */
function buildBarChart(ctx, labels, values) {
  if (!ctx) return;
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Applications',
        data: values,
        backgroundColor: 'rgba(26,86,219,0.85)',
        borderRadius: 8,
        borderSkipped: false
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        x: { grid: { display: false }, ticks: { font: { family: 'Inter', size: 11 } } },
        y: {
          beginAtZero: true,
          grid: { color: '#f1f5f9' },
          ticks: { font: { family: 'Inter', size: 11 }, stepSize: 1 }
        }
      }
    }
  });
}

/**
 * Reusable donut chart builder
 */
function buildDonutChart(ctx, labels, values) {
  if (!ctx) return;
  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels,
      datasets: [{
        data: values,
        backgroundColor: ['#f59e0b','#3b82f6','#10b981','#ef4444'],
        borderWidth: 3,
        borderColor: '#fff',
        hoverOffset: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '68%',
      plugins: {
        legend: { position: 'bottom', labels: { padding: 14, font: { family: 'Inter', size: 12, weight: '600' } } }
      }
    }
  });
}

function initAdminCharts() {
  // ── Overview tab ─────────────────────────────
  const barCtx   = document.getElementById('adminBarChart');
  const donutCtx = document.getElementById('adminDonutChart');

  if (barCtx) {
    buildBarChart(barCtx,
      JSON.parse(barCtx.dataset.labels   || '[]'),
      JSON.parse(barCtx.dataset.values   || '[]')
    );
  }
  if (donutCtx) {
    buildDonutChart(donutCtx,
      JSON.parse(donutCtx.dataset.labels || '["Applied","Under Review","Selected","Rejected"]'),
      JSON.parse(donutCtx.dataset.values || '[0,0,0,0]')
    );
  }

  // ── Analytics tab (unique IDs to avoid conflicts) ──
  const aBarCtx   = document.getElementById('analyticsBarChart');
  const aDonutCtx = document.getElementById('analyticsDonutChart');

  if (aBarCtx) {
    buildBarChart(aBarCtx,
      JSON.parse(aBarCtx.dataset.labels   || '[]'),
      JSON.parse(aBarCtx.dataset.values   || '[]')
    );
  }
  if (aDonutCtx) {
    buildDonutChart(aDonutCtx,
      JSON.parse(aDonutCtx.dataset.labels || '["Applied","Under Review","Selected","Rejected"]'),
      JSON.parse(aDonutCtx.dataset.values || '[0,0,0,0]')
    );
  }
}

// Run on DOM ready
document.addEventListener('DOMContentLoaded', () => {
  initStudentChart();
  initAdminCharts();

  // Intersection Observer for scroll animations
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('animate-fade-up');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.observe-animate').forEach(el => observer.observe(el));

  // Auto-dismiss flash messages
  setTimeout(() => {
    document.querySelectorAll('.flash-alert').forEach(el => {
      el.style.transition = 'opacity .4s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 400);
    });
  }, 5000);
});

/* ─── Confirm Delete ─────────────────────────── */
document.querySelectorAll('.confirm-delete').forEach(btn => {
  btn.addEventListener('click', e => {
    if (!confirm('Are you sure you want to delete this? This action cannot be undone.')) {
      e.preventDefault();
    }
  });
});
