<?php
session_start();
require 'config.php';

// Proteksi halaman: Harus login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Ambil data laporan dari database
$query = "SELECT * FROM reports WHERE user_id = '$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>EcoAction – Tracking Reports</title>
  <link rel="stylesheet" href="style.css"/>
  <style>
    /* Styling tambahan untuk gambar dan status */
    .report-card-img {
      width: 100px;
      height: 100px;
      border-radius: 12px;
      object-fit: cover;
      border: 1px solid var(--border);
    }
    .status-badge {
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
    }
    .status-Pending { background: #fff4e6; color: #e67e22; }
    .status-Reviewed { background: #e7f5ff; color: #2980b9; }
    .status-Resolved { background: #ebfbee; color: #27ae60; }
    
    .empty-state {
      padding: 40px;
      text-align: center;
      color: var(--text-muted);
    }
  </style>
</head>
<body>
<div class="app">

  <div id="sidebar-container"></div>

  <div class="main">
    <header class="topbar">
      <div class="topbar-left">
        <h1>Welcome back, <?php echo htmlspecialchars($username); ?>!</h1>
        <p>Track your environmental impact</p>
      </div>
      <div class="topbar-right">
        <div class="user-info">
          <div class="user-text">
            <div class="user-name"><?php echo htmlspecialchars($username); ?></div>
            <div class="user-role">Eco Contributor</div>
          </div>
          <div class="user-avatar"><?php echo strtoupper(substr($username, 0, 2)); ?></div>
        </div>
      </div>
    </header>

    <main class="content">
      <div class="page-header">
        <h1>My Reports</h1>
        <p>Track the status and progress of your environmental impact reports</p>
      </div>

      <div class="filter-bar">
        <div class="filter-tabs">
          <button class="tab-btn active" onclick="filterReports('all', this)">All</button>
          <button class="tab-btn" onclick="filterReports('Pending', this)">Pending</button>
          <button class="tab-btn" onclick="filterReports('Resolved', this)">Completed</button>
        </div>
        <div class="search-wrap">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" placeholder="Search reports..." oninput="searchReports(this.value)"/>
        </div>
      </div>

      <div class="report-cards" id="reportList">
        <?php if (mysqli_num_rows($result) > 0): ?>
          <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="report-card" data-status="<?php echo $row['status']; ?>">
              <?php if ($row['image_path']): ?>
                <img src="<?php echo $row['image_path']; ?>" class="report-card-img" alt="Report Image">
              <?php else: ?>
                <div class="report-card-img" style="display:flex; align-items:center; justify-content:center; background:#f0f0f0; color:#ccc;">No Image</div>
              <?php endif; ?>

              <div class="report-card-body">
                <div class="report-card-top">
                  <span class="report-card-title"><?php echo htmlspecialchars($row['title']); ?></span>
                  <span class="status-badge status-<?php echo $row['status']; ?>">
                    <?php echo $row['status']; ?>
                  </span>
                </div>
                <p class="report-card-desc"><?php echo htmlspecialchars($row['description']); ?></p>
                <div class="report-card-meta">
                  <span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <?php echo htmlspecialchars($row['location']); ?>
                  </span>
                  <span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                  </span>
                </div>
              </div>
              <div class="report-card-actions">
                <button class="btn-view outline">Details</button>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <div class="empty-state">
            <p>Belum ada laporan. Ayo buat laporan lingkungan pertamamu!</p>
          </div>
        <?php endif; ?>
      </div>

    </main>
  </div>
</div>

<script>
  // Filter Logic
  function filterReports(status, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.report-card').forEach(card => {
      const match = status === 'all' || card.dataset.status === status;
      card.style.display = match ? 'flex' : 'none';
    });
  }

  // Search Logic
  function searchReports(query) {
    const q = query.toLowerCase();
    document.querySelectorAll('.report-card').forEach(card => {
      const title = card.querySelector('.report-card-title').textContent.toLowerCase();
      card.style.display = title.includes(q) ? 'flex' : 'none';
    });
  }

  // Load Sidebar (Fallback included)
  fetch('sidebar.html')
    .then(r => r.text())
    .then(html => {
      document.getElementById('sidebar-container').innerHTML = html;
    })
    .catch(() => {
        // Fallback jika file sidebar.html tidak ditemukan
        console.log("Sidebar file not found.");
    });
</script>
</body>
</html>