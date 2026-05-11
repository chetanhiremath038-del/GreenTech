<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - GreenTech</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --mint: #d4f0e0;
    --sage: #a8d5b5;
    --green: #2e9e5b;
    --green-dark: #1a6e3c;
    --green-light: rgba(46,158,91,0.10);
    --green-glow: rgba(46,158,91,0.18);
    --cream: #f4faf6;
    --white: #ffffff;
    --text: #0d2e1a;
    --text-mid: #2d5a3e;
    --muted: rgba(13,46,26,0.45);
    --border: rgba(46,158,91,0.18);
    --border-strong: rgba(46,158,91,0.35);
    --card-shadow: 0 4px 24px rgba(46,158,91,0.08), 0 1px 4px rgba(0,0,0,0.04);
  }

  html, body {
    min-height: 100%;
    background: var(--cream);
    color: var(--text);
    font-family: 'Jost', sans-serif;
  }

  body::before {
    content: '';
    position: fixed; top: -20%; right: -10%;
    width: 55vw; height: 55vw;
    background: radial-gradient(circle, rgba(168,213,181,0.35) 0%, transparent 65%);
    border-radius: 50%; pointer-events: none; z-index: 0;
    animation: drift1 14s ease-in-out infinite;
  }
  body::after {
    content: '';
    position: fixed; bottom: -15%; left: -10%;
    width: 45vw; height: 45vw;
    background: radial-gradient(circle, rgba(212,240,224,0.45) 0%, transparent 65%);
    border-radius: 50%; pointer-events: none; z-index: 0;
    animation: drift2 18s ease-in-out infinite;
  }
  @keyframes drift1 { 0%,100%{transform:translate(0,0)} 50%{transform:translate(-25px,18px)} }
  @keyframes drift2 { 0%,100%{transform:translate(0,0)} 50%{transform:translate(18px,-25px)} }

  .leaf-bg {
    position: fixed; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%232e9e5b' fill-opacity='0.04'%3E%3Cpath d='M50 50c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10s-10-4.477-10-10 4.477-10 10-10zM10 10c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10S0 25.523 0 20s4.477-10 10-10z'/%3E%3C/g%3E%3C/svg%3E");
    pointer-events: none; z-index: 0;
  }

  /* HEADER */
  .header {
    position: fixed; top: 0; left: 0;
    width: 100%; z-index: 1000;
    padding: 14px 48px;
    background: rgba(244,250,246,0.85);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid var(--border);
  }
  .nav-container { display:flex; justify-content:space-between; align-items:center; }
  .logo-section { display:flex; align-items:center; gap:10px; cursor:pointer; text-decoration:none; }
  .site-title { font-family:'Playfair Display',serif; font-size:22px; font-weight:700; color:var(--green-dark); }
  .navbar ul { display:flex; align-items:center; list-style:none; gap:2px; }
  .nav-link { font-size:14px; font-weight:500; color:var(--text-mid); padding:7px 14px; border-radius:50px; text-decoration:none; transition:0.2s; }
  .nav-link:hover { color:var(--green-dark); background:var(--green-light); }
  .nav-cta { font-size:14px; font-weight:600; color:var(--white); background:var(--green); padding:8px 20px; border-radius:50px; text-decoration:none; transition:0.25s; box-shadow:0 4px 16px var(--green-glow); }
  .nav-cta:hover { background:var(--green-dark); transform:translateY(-1px); }

  /* PAGE */
  .page {
    position: relative; z-index: 1;
    min-height: 100vh;
    padding: 90px 32px 48px;
    max-width: 1200px;
    margin: 0 auto;
  }

  .page-title {
    font-family: 'Playfair Display', serif;
    font-size: 28px; font-weight: 700;
    color: var(--text);
    margin-bottom: 28px;
  }
  .page-title span { color: var(--green); }

  .dashboard-grid {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 24px;
    align-items: start;
  }

  @media(max-width:900px) {
    .dashboard-grid { grid-template-columns: 1fr; }
  }

  /* PROFILE CARD */
  .profile-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 28px;
    padding: 36px 28px 28px;
    box-shadow: var(--card-shadow);
    display: flex; flex-direction: column; align-items: center; gap: 0;
    animation: slideUp 0.6s cubic-bezier(0.34,1.56,0.64,1) both;
    position: relative; overflow: hidden;
  }
  .profile-card::before {
    content: '';
    position: absolute; top:0; left:0; right:0; height:80px;
    background: linear-gradient(135deg, rgba(46,158,91,0.12), rgba(168,213,181,0.2));
    border-radius: 28px 28px 0 0;
  }

  .avatar-wrap {
    position: relative;
    width: 96px; height: 96px;
    margin-bottom: 16px;
    z-index: 1;
  }
  .avatar-ring {
    width: 96px; height: 96px;
    border-radius: 50%;
    border: 3px solid var(--green);
    box-shadow: 0 0 0 5px rgba(46,158,91,0.12), 0 8px 24px rgba(46,158,91,0.2);
    overflow: hidden;
    cursor: pointer;
    position: relative;
    background: var(--green-light);
    transition: box-shadow 0.2s;
  }
  .avatar-ring:hover { box-shadow: 0 0 0 5px rgba(46,158,91,0.25), 0 8px 24px rgba(46,158,91,0.3); }
  .avatar-ring img {
    width: 100%; height: 100%;
    object-fit: cover;
  }
  .avatar-initials {
    width: 100%; height: 100%;
    display: flex; align-items:center; justify-content:center;
    font-family: 'Playfair Display', serif;
    font-size: 28px; font-weight: 700; color: var(--white);
    background: linear-gradient(135deg, var(--green), var(--green-dark));
  }
  .avatar-edit {
    position: absolute; bottom:2px; right:2px;
    width: 26px; height: 26px; border-radius:50%;
    background: var(--green); color:#fff;
    display:flex; align-items:center; justify-content:center;
    font-size:12px; cursor:pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    border: 2px solid var(--white);
    transition: background 0.2s, transform 0.2s;
  }
  .avatar-edit:hover { background: var(--green-dark); transform: scale(1.1); }
  #avatarInput { display:none; }

  .profile-name {
    font-family: 'Playfair Display', serif;
    font-size: 20px; font-weight: 700; color: var(--text);
    margin-bottom: 4px; text-align: center;
  }
  .profile-email {
    font-size: 12px; color: var(--muted);
    margin-bottom: 20px; text-align: center;
  }

  .profile-divider { width:100%; height:1px; background:var(--border); margin-bottom:18px; }

  .profile-stat { width:100%; font-size:14px; color:var(--text-mid); padding:7px 0; display:flex; justify-content:space-between; }
  .profile-stat strong { color:var(--green-dark); font-weight:600; }

  .profile-actions { width:100%; display:flex; flex-direction:column; gap:10px; margin-top:20px; }
  .profile-btn {
    width:100%; padding:12px;
    border-radius:12px; border:none;
    font-family:'Jost',sans-serif; font-size:14px; font-weight:600;
    cursor:pointer; transition:0.2s;
    text-align:center; text-decoration:none;
    display:block;
  }
  .btn-primary { background:linear-gradient(135deg,var(--green),var(--green-dark)); color:#fff; box-shadow:0 6px 20px rgba(46,158,91,0.25); }
  .btn-primary:hover { transform:translateY(-1px); box-shadow:0 8px 24px rgba(46,158,91,0.35); }
  .btn-outline { background:transparent; color:var(--green-dark); border:1.5px solid var(--border-strong); }
  .btn-outline:hover { background:var(--green-light); }
  .btn-danger { background:transparent; color:#dc2626; border:1.5px solid rgba(220,38,38,0.25); }
  .btn-danger:hover { background:rgba(220,38,38,0.06); }

  /* RIGHT COLUMN */
  .right-col { display:flex; flex-direction:column; gap:20px; }

  /* STATS GRID */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px,1fr));
    gap: 16px;
  }

  .stat-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 28px 20px;
    box-shadow: var(--card-shadow);
    text-align: center;
    animation: slideUp 0.6s cubic-bezier(0.34,1.56,0.64,1) both;
    transition: transform 0.2s, box-shadow 0.2s;
    cursor: default;
  }
  .stat-card:hover { transform:translateY(-3px); box-shadow:0 12px 40px rgba(46,158,91,0.13); }
  .stat-card:nth-child(2) { animation-delay:0.08s; }
  .stat-card:nth-child(3) { animation-delay:0.14s; }
  .stat-card:nth-child(4) { animation-delay:0.20s; }
  .stat-card:nth-child(5) { animation-delay:0.26s; }

  .stat-icon {
    font-size: 28px; margin-bottom: 10px;
    display:block;
  }
  .stat-label {
    font-size: 13px; font-weight:600;
    color: var(--green); letter-spacing:0.04em;
    margin-bottom: 8px; line-height:1.3;
  }
  .stat-value {
    font-family: 'Playfair Display', serif;
    font-size: 36px; font-weight: 700;
    color: var(--text);
    animation: countUp 1s ease-out both;
  }

  @keyframes countUp { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:none} }

  /* ACTIVITY TABLE */
  .section-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 24px;
    box-shadow: var(--card-shadow);
    animation: slideUp 0.7s cubic-bezier(0.34,1.56,0.64,1) 0.3s both;
  }
  .section-title {
    font-family:'Playfair Display',serif;
    font-size:16px; font-weight:700; color:var(--text);
    margin-bottom:18px; display:flex; align-items:center; gap:8px;
  }
  .section-title::after { content:''; flex:1; height:1px; background:var(--border); }

  table { width:100%; border-collapse:collapse; font-size:13px; }
  th { text-align:left; color:var(--muted); font-weight:600; font-size:11px; letter-spacing:0.08em; text-transform:uppercase; padding:0 12px 12px 0; }
  td { padding:10px 12px 10px 0; border-top:1px solid var(--border); color:var(--text-mid); }
  tr:hover td { background:var(--green-light); }
  .badge-status {
    display:inline-flex; align-items:center; gap:5px;
    font-size:11px; font-weight:600; padding:3px 10px; border-radius:50px;
  }
  .badge-pending { background:rgba(234,179,8,0.12); color:#854d0e; }
  .badge-approved { background:rgba(46,158,91,0.12); color:var(--green-dark); }
  .badge-collected { background:rgba(59,130,246,0.12); color:#1e40af; }

  @keyframes slideUp {
    from { opacity:0; transform:translateY(30px) scale(0.98); }
    to   { opacity:1; transform:none; }
  }

  /* Toast */
  .toast {
    position:fixed; bottom:28px; right:28px; z-index:9999;
    background:var(--green-dark); color:#fff;
    padding:12px 22px; border-radius:14px;
    font-size:14px; font-weight:500;
    box-shadow:0 8px 32px rgba(0,0,0,0.18);
    transform:translateY(80px); opacity:0;
    transition:0.35s cubic-bezier(0.34,1.56,0.64,1);
    pointer-events:none;
  }
  .toast.show { transform:none; opacity:1; }
</style>
</head>
<body>
<div class="leaf-bg"></div>

<header class="header">
  <div class="nav-container">
    <a href="Home.php" class="logo-section">
      <svg width="30" height="30" viewBox="0 0 36 36" fill="none">
        <path d="M18 3L33 12V24L18 33L3 24V12L18 3Z" stroke="#2e9e5b" stroke-width="1.5" fill="none"/>
        <path d="M18 9L27 14.5V23L18 27L9 23V14.5L18 9Z" fill="rgba(46,158,91,0.15)"/>
        <circle cx="18" cy="18" r="4" fill="#2e9e5b"/>
      </svg>
      <span class="site-title">GreenTech</span>
    </a>
    <nav class="navbar">
      <ul>
        <li><a href="Home.php" class="nav-link">Home</a></li>
        <li><a href="Awareness.php" class="nav-link">Awareness</a></li>
        <li><a href="Sell.php" class="nav-link">Sell E-Waste</a></li>
        <li><a href="Buy_Product.php" class="nav-link">Buy Products</a></li>
        <li><a href="Centers.php" class="nav-link">Centers</a></li>
        <li><a href="L.php" class="nav-cta" id="navAuthBtn">Logout →</a></li>
      </ul>
    </nav>
  </div>
</header>

<main class="page">
  <div class="page-title">Admin <span>Dashboard</span> 🌿</div>

  <div class="dashboard-grid">

    <!-- PROFILE CARD -->
    <div class="profile-card">
      <div class="avatar-wrap">
        <div class="avatar-ring" onclick="document.getElementById('avatarInput').click()" title="Change photo">
          <div class="avatar-initials" id="avatarInitials">CH</div>
          <img id="avatarImg" src="" alt="Profile" style="display:none;position:absolute;top:0;left:0;" />
        </div>
        <div class="avatar-edit" onclick="document.getElementById('avatarInput').click()">✏️</div>
      </div>
      <input type="file" id="avatarInput" accept="image/*" onchange="handleAvatarChange(event)">

      <div class="profile-name" id="profileName">Welcome, Chetan</div>
      <div class="profile-email" id="profileEmail">chetan@greentech.in</div>
      <div class="profile-divider"></div>

      <div class="profile-stat"><span>Total Users</span><strong id="statUsers">5</strong></div>
      <div class="profile-stat"><span>E-Waste Submissions</span><strong id="statSubs">2</strong></div>
      <div class="profile-stat"><span>Reward Points</span><strong id="statPoints">20</strong></div>

      <div class="profile-actions">
        <a href="view_submissions.php" class="profile-btn btn-primary" >View Submissions</a>
        <a href="Sell.php" class="profile-btn btn-outline">Submit New Waste</a>
        <a href="L.php" class="profile-btn btn-danger" onclick="handleLogout()">Logout</a>
      </div>
    </div>

    <!-- RIGHT COLUMN -->
    <div class="right-col">

      <!-- STATS -->
      <div class="stats-grid">
        <div class="stat-card">
          <span class="stat-icon">👥</span>
          <div class="stat-label">Total Users</div>
          <div class="stat-value" id="cardUsers">5</div>
        </div>
        <div class="stat-card">
          <span class="stat-icon">📦</span>
          <div class="stat-label">Total Submissions</div>
          <div class="stat-value" id="cardSubs">2</div>
        </div>
        <div class="stat-card">
          <span class="stat-icon">⭐</span>
          <div class="stat-label">Total Reward Points</div>
          <div class="stat-value" id="cardPoints">20</div>
        </div>
        <div class="stat-card">
          <span class="stat-icon">📱</span>
          <div class="stat-label">Total Mobiles</div>
          <div class="stat-value" id="cardMobiles">1</div>
        </div>
        <div class="stat-card">
          <span class="stat-icon">🎧</span>
          <div class="stat-label">Total Earbuds</div>
          <div class="stat-value" id="cardEarbuds">0</div>
        </div>
        <div class="stat-card">
          <span class="stat-icon">💻</span>
          <div class="stat-label">Total Laptops</div>
          <div class="stat-value" id="cardLaptops">1</div>
        </div>
      </div>

      <!-- RECENT SUBMISSIONS TABLE -->
      <div class="section-card" id="submissions">
        <div class="section-title">Recent Submissions</div>
        <table>
          <thead>
            <tr>
              <th>User</th>
              <th>Item</th>
              <th>Date</th>
              <th>Points</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="submissionsBody">
            <tr>
              <td>Chetan H.</td>
              <td>📱 Mobile Phone</td>
              <td>08 May 2026</td>
              <td>10</td>
              <td><span class="badge-status badge-approved">● Approved</span></td>
            </tr>
            <tr>
              <td>Chetan H.</td>
              <td>💻 Laptop</td>
              <td>05 May 2026</td>
              <td>10</td>
              <td><span class="badge-status badge-pending">● Pending</span></td>
            </tr>
            <tr>
              <td>Ananya R.</td>
              <td>🖥️ Monitor</td>
              <td>02 May 2026</td>
              <td>15</td>
              <td><span class="badge-status badge-collected">● Collected</span></td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</main>

<div class="toast" id="toast">✅ Profile photo updated!</div>

<script>
// Load saved user data from localStorage
function loadUserData() {
  const data = JSON.parse(localStorage.getItem('gt_user') || '{}');
  const name = data.name || 'Chetan H.';
  const email = data.email || 'chetan@greentech.in';
  const initials = name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0,2);

  document.getElementById('profileName').textContent = 'Welcome, ' + name.split(' ')[0];
  document.getElementById('profileEmail').textContent = email;
  document.getElementById('avatarInitials').textContent = initials;

  // Load saved avatar
  const savedAvatar = localStorage.getItem('gt_avatar');
  if (savedAvatar) {
    showAvatarImage(savedAvatar);
  }
}

function showAvatarImage(src) {
  const img = document.getElementById('avatarImg');
  const initials = document.getElementById('avatarInitials');
  img.src = src;
  img.style.display = 'block';
  img.style.width = '100%';
  img.style.height = '100%';
  img.style.objectFit = 'cover';
  img.style.position = 'absolute';
  img.style.top = '0'; img.style.left = '0';
  initials.style.display = 'none';
}

function handleAvatarChange(e) {
  const file = e.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function(ev) {
    const src = ev.target.result;
    localStorage.setItem('gt_avatar', src);
    showAvatarImage(src);
    showToast('✅ Profile photo updated!');
  };
  reader.readAsDataURL(file);
}

function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3000);
}

function handleLogout() {
  localStorage.removeItem('gt_user');
  localStorage.removeItem('gt_avatar');
}

// Animate stat counters
function animateCounter(el, target) {
  let current = 0;
  const step = Math.ceil(target / 30);
  const timer = setInterval(() => {
    current = Math.min(current + step, target);
    el.textContent = current;
    if (current >= target) clearInterval(timer);
  }, 40);
}

window.addEventListener('DOMContentLoaded', () => {
  loadUserData();
  const counters = [
    ['cardUsers', 5], ['cardSubs', 2], ['cardPoints', 20],
    ['cardMobiles', 1], ['cardEarbuds', 0], ['cardLaptops', 1],
    ['statUsers', 5], ['statSubs', 2], ['statPoints', 20]
  ];
  counters.forEach(([id, val]) => {
    const el = document.getElementById(id);
    if (el && val > 0) animateCounter(el, val);
  });
});
</script>
</body>
</html>