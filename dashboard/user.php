    <?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$userName  = htmlspecialchars($_SESSION['user']['name'] ?? 'User');
$userRole  = htmlspecialchars($_SESSION['user']['role'] ?? 'User');
$userInitials = strtoupper(substr($userName, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMDC — User Dashboard</title>
    <link rel="stylesheet" href="style.css" />
    <style>
      .campaigns-grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(280px,1fr)); gap:16px; margin-top:16px; }
      .campaign-card { background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius-lg); padding:20px; }
      .campaign-card h4 { font-size:14px; font-weight:600; margin-bottom:6px; }
      .campaign-card p  { font-size:12.5px; color:var(--text-secondary); margin-bottom:12px; }
      .progress-bar-wrap { background:rgba(255,255,255,0.07); border-radius:99px; height:6px; margin-bottom:8px; }
      .progress-bar-fill { background:var(--accent); border-radius:99px; height:6px; transition:width 0.4s; }
      .progress-label { font-size:11.5px; color:var(--text-muted); margin-bottom:12px; }
      .modal-backdrop { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:400; align-items:center; justify-content:center; }
      .modal-backdrop.open { display:flex; }
      .form-label { display:block; font-size:12.5px; font-weight:600; color:var(--text-secondary); margin-bottom:6px; }
      .form-control { width:100%; background:var(--bg-base); border:1px solid var(--border); border-radius:var(--radius-sm); color:var(--text-primary); font-family:var(--font-sans); font-size:14px; padding:9px 12px; margin-bottom:14px; }
      .form-control:focus { outline:none; border-color:var(--accent); }
      select.form-control { cursor:pointer; }
      .check-row { display:flex; gap:8px; align-items:flex-start; font-size:12.5px; color:var(--text-secondary); margin-bottom:16px; }
      .check-row input { margin-top:2px; flex-shrink:0; }
    </style>
</head>
<body>
<aside class="sidebar">
  <div class="sidebar-logo"><div class="logo-icon">UM</div><div class="logo-text"><strong>UMDC</strong><span>User Portal</span></div></div>
  <nav>
    <div class="nav-section">
      <div class="nav-label">My Account</div>
      <a href="#" class="nav-item active" onclick="showSection('campaigns')">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>Campaigns
      </a>
      <a href="#" class="nav-item" onclick="showSection('my-donations')">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>My Donations
      </a>
    </div>
  </nav>
  <div class="sidebar-footer">
    <div class="avatar-sm"><?= $userInitials ?></div>
    <div class="user-info"><strong><?= $userName ?></strong><span><?= $userRole ?></span></div>
    <a href="logout.php" class="logout-btn" title="Logout"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></a>
  </div>
</aside>

<main class="main">
  <!-- Campaigns section -->
  <div id="section-campaigns" class="page active">
    <div class="page-header">
      <h1>Active Campaigns</h1>
      <p>Browse and donate to active campaigns.</p>
    </div>
    <div class="campaigns-grid" id="campaign-list">
      <!-- Populated by JS -->
    </div>
  </div>

  <!-- My Donations section -->
  <div id="section-my-donations" class="page">
    <div class="page-header">
      <h1>My Donations</h1>
      <p>Your donation history.</p>
    </div>
    <div class="table-card">
      <div class="table-wrap">
        <table>
          <thead><tr><th>ID</th><th>Campaign</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
          <tbody id="donation-history">
            <tr><td>#DN12345</td><td>Global Health Foundation</td><td>₱500.00</td><td class="muted">May 8, 2026</td><td><span class="badge badge-green">Approved</span></td></tr>
            <tr><td>#DN12346</td><td>Education for All</td><td>₱250.00</td><td class="muted">May 9, 2026</td><td><span class="badge badge-yellow">Pending</span></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<!-- Donation Modal -->
<div class="modal-backdrop" id="donate-modal">
  <div class="modal">
    <div class="modal-header">
      <h3>Make a Donation</h3>
      <button class="modal-close" onclick="closeModal()">×</button>
    </div>
    <div class="modal-body">
      <div id="modal-campaign-info" style="margin-bottom:14px;font-weight:600;color:var(--text-primary)"></div>
      <label class="form-label">Donation Type</label>
      <select class="form-control" id="donation-type" onchange="toggleDonationType()">
        <option value="cash">Cash Donation</option>
        <option value="item">Item Donation</option>
        <option value="service">Service Donation</option>
      </select>

      <div id="cash-fields">
        <label class="form-label">Amount (₱)</label>
        <input type="number" class="form-control" id="donate-amount" min="10" step="0.01" placeholder="Minimum ₱10.00" />
      </div>
      <div id="item-fields" style="display:none">
        <label class="form-label">Item Name</label>
        <input type="text" class="form-control" id="item-name" placeholder="e.g. Winter jackets" />
        <label class="form-label">Quantity</label>
        <input type="number" class="form-control" id="item-qty" min="1" placeholder="1" />
        <label class="form-label">Description</label>
        <textarea class="form-control" id="item-desc" rows="2" placeholder="Optional description"></textarea>
      </div>
      <div id="service-fields" style="display:none">
        <label class="form-label">Service Description</label>
        <textarea class="form-control" id="service-desc" rows="3" placeholder="Describe the service you are donating"></textarea>
      </div>

      <div class="check-row">
        <input type="checkbox" id="confirm-check" />
        <label for="confirm-check">I confirm this donation is legitimate and I understand it will be recorded for transparency.</label>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
      <button class="btn btn-primary" onclick="submitDonation()">Confirm Donation</button>
    </div>
  </div>
</div>

<script>
const CSRF = '<?= $_SESSION['csrf_token'] ?>';
let activeCampaignId = null;

const campaigns = [
  { id: 1, title: 'Global Health Foundation', description: 'Providing medical supplies to underserved communities worldwide.', current: 75000, target: 100000 },
  { id: 2, title: 'Education for All',         description: 'Funding schools and educational materials in developing regions.', current: 42000, target: 60000 },
  { id: 3, title: 'Clean Water Initiative',    description: 'Building water wells and purification systems in rural areas.', current: 88000, target: 120000 },
  { id: 4, title: "Children's Relief Fund",    description: 'Emergency aid for displaced children and families.',              current: 31000, target: 50000 },
];

function renderCampaigns() {
  const list = document.getElementById('campaign-list');
  list.innerHTML = campaigns.map(c => {
    const pct = Math.round((c.current / c.target) * 100);
    return `<div class="campaign-card">
      <h4>${c.title}</h4>
      <p>${c.description}</p>
      <div class="progress-bar-wrap"><div class="progress-bar-fill" style="width:${pct}%"></div></div>
      <div class="progress-label">₱${c.current.toLocaleString()} / ₱${c.target.toLocaleString()} (${pct}%)</div>
      <button class="btn btn-primary btn-sm" onclick="openModal(${c.id}, '${c.title}')">Donate</button>
    </div>`;
  }).join('');
}

function showSection(name) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.getElementById('section-' + name).classList.add('active');
  document.querySelectorAll('.nav-item').forEach(a => a.classList.remove('active'));
  event.currentTarget.classList.add('active');
}

function openModal(id, title) {
  activeCampaignId = id;
  document.getElementById('modal-campaign-info').textContent = title;
  document.getElementById('donate-modal').classList.add('open');
}
function closeModal() {
  document.getElementById('donate-modal').classList.remove('open');
}

function toggleDonationType() {
  const type = document.getElementById('donation-type').value;
  document.getElementById('cash-fields').style.display    = type === 'cash'    ? '' : 'none';
  document.getElementById('item-fields').style.display    = type === 'item'    ? '' : 'none';
  document.getElementById('service-fields').style.display = type === 'service' ? '' : 'none';
}

function submitDonation() {
  if (!document.getElementById('confirm-check').checked) {
    alert('Please confirm the donation before proceeding.');
    return;
  }
  const type = document.getElementById('donation-type').value;
  if (type === 'cash') {
    const amt = parseFloat(document.getElementById('donate-amount').value);
    if (!amt || amt < 10) { alert('Minimum donation is ₱10.00'); return; }
  }
  // In production this would POST to api.php
  alert('Donation submitted successfully! It will appear in your history after approval.');
  closeModal();
}

renderCampaigns();
</script>
</body>
</html>
