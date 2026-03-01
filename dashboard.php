<?php
session_start();

// Jika tidak ada session user_id, tendang balik ke login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<body>
    <a href="logout.php">Sign Out</a>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>EcoAction – Dashboard</title>
  <link rel="stylesheet" href="style.css"/>
</head>
<body>
<div class="app">

  <!-- SIDEBAR (loaded via JS) -->
  <div id="sidebar-container"></div>

  <!-- MAIN -->
  <div class="main">

    <!-- TOPBAR -->
    <header class="topbar">
      <div class="topbar-left">
        <h1>Welcome back, Sarah!</h1>
        <p>Track your environmental impact</p>
      </div>
      <div class="topbar-right">
        <button class="notif-btn" title="Notifications">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
          </svg>
        </button>
        <div class="user-info">
          <div class="user-text">
            <div class="user-name">Sarah Johnson</div>
            <div class="user-role">Eco Contributor</div>
          </div>
          <div class="user-avatar">SJ</div>
        </div>
      </div>
    </header>

    <!-- CONTENT -->
    <main class="content">

      <!-- Stat Cards -->
      <div class="stat-grid">
        <div class="stat-card">
          <div class="stat-card-top">
            <div class="stat-icon blue">📄</div>
            <span class="stat-badge positive">+12%</span>
          </div>
          <div class="stat-label">Total Reports</div>
          <div class="stat-value">48</div>
        </div>

        <div class="stat-card">
          <div class="stat-card-top">
            <div class="stat-icon yellow">🕐</div>
            <span class="stat-badge warning">Active</span>
          </div>
          <div class="stat-label">In Progress</div>
          <div class="stat-value">7</div>
        </div>

        <div class="stat-card">
          <div class="stat-card-top">
            <div class="stat-icon green">✅</div>
            <span class="stat-badge neutral">85%</span>
          </div>
          <div class="stat-label">Completed</div>
          <div class="stat-value">41</div>
        </div>
      </div>

      <!-- Recent Reports -->
      <div class="section-card">
        <div class="section-header">
          <div class="section-header-left">
            <h2>Recent Reports</h2>
            <p>Your latest environmental submissions</p>
          </div>
          <a href="upload.html" class="btn-upload">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Upload Report
          </a>
        </div>

        <div class="report-list">

          <a href="#" class="report-row">
            <div class="report-icon" style="background:#e9f7ef">♻️</div>
            <div class="report-info">
              <div class="report-title">Plastic Waste Reduction Initiative</div>
              <div class="report-desc">Community recycling program in downtown area</div>
              <div class="report-meta">
                <span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                  Dec 15, 2024
                </span>
                <span>·</span>
                <span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  Sarah Johnson
                </span>
              </div>
            </div>
            <div class="report-right">
              <span class="status-badge completed">Completed</span>
              <div class="arrow-btn">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
              </div>
            </div>
          </a>

          <a href="#" class="report-row">
            <div class="report-icon" style="background:#e8f4fd">💧</div>
            <div class="report-info">
              <div class="report-title">Water Conservation Project</div>
              <div class="report-desc">Installing rainwater harvesting systems</div>
              <div class="report-meta">
                <span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                  Dec 18, 2024
                </span>
                <span>·</span>
                <span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  Sarah Johnson
                </span>
              </div>
            </div>
            <div class="report-right">
              <span class="status-badge inprogress">In Progress</span>
              <div class="arrow-btn">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
              </div>
            </div>
          </a>

          <a href="#" class="report-row">
            <div class="report-icon" style="background:#f3e8fd">🌲</div>
            <div class="report-info">
              <div class="report-title">Urban Reforestation Campaign</div>
              <div class="report-desc">Planting 500 trees in city parks</div>
              <div class="report-meta">
                <span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                  Dec 20, 2024
                </span>
                <span>·</span>
                <span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  Sarah Johnson
                </span>
              </div>
            </div>
            <div class="report-right">
              <span class="status-badge inprogress">In Progress</span>
              <div class="arrow-btn">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
              </div>
            </div>
          </a>

          <a href="#" class="report-row">
            <div class="report-icon" style="background:#fef9e7">☀️</div>
            <div class="report-info">
              <div class="report-title">Solar Energy Installation</div>
              <div class="report-desc">Community solar panel project for schools</div>
              <div class="report-meta">
                <span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                  Dec 10, 2024
                </span>
                <span>·</span>
                <span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  Sarah Johnson
                </span>
              </div>
            </div>
            <div class="report-right">
              <span class="status-badge completed">Completed</span>
              <div class="arrow-btn">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
              </div>
            </div>
          </a>

          <a href="#" class="report-row">
            <div class="report-icon" style="background:#e0f7f4">🐟</div>
            <div class="report-info">
              <div class="report-title">Ocean Cleanup Initiative</div>
              <div class="report-desc">Beach cleaning and marine conservation</div>
              <div class="report-meta">
                <span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                  Dec 8, 2024
                </span>
                <span>·</span>
                <span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  Sarah Johnson
                </span>
              </div>
            </div>
            <div class="report-right">
              <span class="status-badge completed">Completed</span>
              <div class="arrow-btn">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
              </div>
            </div>
          </a>

        </div>
      </div>

    </main>
  </div><!-- /main -->

</div><!-- /app -->

<script>
  // Load sidebar component
  fetch('sidebar.html')
    .then(r => r.text())
    .then(html => {
      document.getElementById('sidebar-container').innerHTML = html;
      // Set active nav item based on current page
      const page = location.pathname.split('/').pop() || 'dashboard.html';
      document.querySelectorAll('.nav-item').forEach(el => {
        if (el.dataset.page === page) el.classList.add('active');
      });
    })
    .catch(() => {
      // Fallback jika fetch tidak bisa jalan (buka langsung dari file://)
      // Sidebar di-render inline
      const fallback = document.createElement('aside');
      fallback.className = 'sidebar';
      fallback.innerHTML = `
        <div class="sidebar-brand">
          <div class="sidebar-logo">🌿</div>
          <span class="sidebar-brand-name">EcoAction</span>
        </div>
        <nav class="sidebar-nav">
          <a href="dashboard.html" class="nav-item active" data-page="dashboard.html">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            Dashboard
          </a>
          <a href="upload.html" class="nav-item" data-page="upload.html">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            Upload Report
          </a>
          <a href="tracking.html" class="nav-item" data-page="tracking.html">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            Tracking Reports
          </a>
          <a href="articles.html" class="nav-item" data-page="articles.html">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            Articles
          </a>
        </nav>
        <div class="sidebar-impact">
          <div class="impact-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
          </div>
          <p class="impact-title">Your Impact</p>
          <p class="impact-sub">12 reports submitted</p>
        </div>
      `;
      document.getElementById('sidebar-container').replaceWith(fallback);
    });
</script>
</body>
</html>