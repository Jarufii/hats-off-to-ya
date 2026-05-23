<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
// Restrict admin page to Administrator role
if (($user['role'] ?? '') !== 'Administrator') {
    header('Location: dashboard.php');
    exit;
}
$userName     = htmlspecialchars($user['name'] ?? 'John Doe');
$userRole     = htmlspecialchars($user['role'] ?? 'Administrator');
$userInitials = strtoupper(substr($userName, 0, 1) . substr(strrchr($userName, ' ') ?: ' ', 1, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>UMDC — Admin</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<aside class="sidebar">
  <div class="sidebar-logo"><div class="logo-icon">UM</div><div class="logo-text"><strong>UMDC</strong><span>Admin Panel</span></div></div>
  <nav>
    <div class="nav-section">
      <div class="nav-label">Operations</div>
      <a href="dashboard.php" class="nav-item"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Dashboard</a>
      <a href="donations.php" class="nav-item"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>Donations</a>
      <a href="approvals.php" class="nav-item"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Approvals</a>
      <a href="courier.php" class="nav-item"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>Courier</a>
    </div>
    <div class="nav-section">
      <div class="nav-label">Analytics</div>
      <a href="analytics.php" class="nav-item"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>Analytics</a>
      <a href="reports.php" class="nav-item"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>Reports</a>
    </div>
    <div class="nav-section">
      <div class="nav-label">Security</div>
      <a href="frauds.php" class="nav-item"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>Frauds</a>
      <a href="review.php" class="nav-item"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>Review</a>
    </div>
    <div class="nav-section">
      <div class="nav-label">Management</div>
      <a href="users.php" class="nav-item"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Users</a>
      <a href="organization.php" class="nav-item"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>Organization</a>
      <a href="system.php" class="nav-item"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>System</a>
      <a href="admin.php" class="nav-item active"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>Admin</a>
    </div>
  </nav>
  <div class="sidebar-footer">
    <div class="avatar-sm"><?= $userInitials ?></div>
    <div class="user-info"><strong><?= $userName ?></strong><span><?= $userRole ?></span></div>
    <a href="logout.php" class="logout-btn" title="Logout"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></a>
  </div>
</aside>

<main class="main">
  <div class="page active">
    <div class="page-header">
      <h1>Admin Control Panel</h1>
      <p>System-level settings and privileged administrative actions.</p>
    </div>

    <div class="alert alert-info">
      <div class="alert-icon"><svg width="18" height="18" fill="none" stroke="#3b82f6" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
      <div class="alert-body"><strong>Administrator access</strong><p>This area is restricted to administrators only. All actions are logged.</p></div>
    </div>

    <div class="stat-grid">
      <div class="stat-card">
        <div class="stat-top"><div class="stat-icon" style="background:var(--blue-bg)"><svg width="20" height="20" fill="none" stroke="var(--blue)" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><span class="stat-badge up">↑ +3</span></div>
        <div class="stat-value">3,847</div><div class="stat-label">Total Users</div>
      </div>
      <div class="stat-card">
        <div class="stat-top"><div class="stat-icon" style="background:var(--green-bg)"><svg width="20" height="20" fill="none" stroke="var(--green)" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></div><span class="stat-badge up">↑ +2</span></div>
        <div class="stat-value">348</div><div class="stat-label">Organizations</div>
      </div>
      <div class="stat-card">
        <div class="stat-top"><div class="stat-icon" style="background:var(--yellow-bg)"><svg width="20" height="20" fill="none" stroke="var(--yellow)" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div><span class="stat-badge up">↑ +1</span></div>
        <div class="stat-value">5</div><div class="stat-label">Admin Accounts</div>
      </div>
      <div class="stat-card">
        <div class="stat-top"><div class="stat-icon" style="background:var(--pink-bg)"><svg width="20" height="20" fill="none" stroke="var(--pink)" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg></div><span class="stat-badge up">↑ 99.9%</span></div>
        <div class="stat-value">Optimal</div><div class="stat-label">System Health</div>
      </div>
    </div>

    <div class="table-card">
      <div class="table-card-header"><h3>Admin Actions Log</h3></div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Action</th><th>Performed By</th><th>Target</th><th>Date</th><th>Result</th></tr></thead>
          <tbody>
            <tr><td>Approved Donation</td><td>John Doe</td><td class="muted">#DN12345</td><td class="muted">May 10, 2026</td><td><span class="badge badge-green">Success</span></td></tr>
            <tr><td>User Status Update</td><td>John Doe</td><td class="muted">#USR12349</td><td class="muted">May 10, 2026</td><td><span class="badge badge-green">Success</span></td></tr>
            <tr><td>Fraud Review</td><td>John Doe</td><td class="muted">#DN12351</td><td class="muted">May 10, 2026</td><td><span class="badge badge-yellow">Pending</span></td></tr>
            <tr><td>Organization Approved</td><td>John Doe</td><td class="muted">#ORG12347</td><td class="muted">May 9, 2026</td><td><span class="badge badge-green">Success</span></td></tr>
            <tr><td>Report Generated</td><td>John Doe</td><td class="muted">RPT001</td><td class="muted">May 9, 2026</td><td><span class="badge badge-green">Success</span></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
</body>
</html>
