<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - GreenTech</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --mint: #d4f0e0;
    --sage: #a8d5b5;
    --green: #2e9e5b;
    --green-dark: #1a6e3c;
    --green-light: rgba(46,158,91,0.12);
    --green-glow: rgba(46,158,91,0.2);
    --cream: #f4faf6;
    --white: #ffffff;
    --text: #0d2e1a;
    --text-mid: #2d5a3e;
    --muted: rgba(13,46,26,0.45);
    --border: rgba(46,158,91,0.2);
    --border-strong: rgba(46,158,91,0.4);
  }

  html, body { height:100%; background:var(--cream); color:var(--text); font-family:'Jost',sans-serif; overflow-x:hidden; }

  body::before { content:''; position:fixed; top:-20%; right:-10%; width:60vw; height:60vw; background:radial-gradient(circle,rgba(168,213,181,0.4) 0%,transparent 65%); border-radius:50%; pointer-events:none; z-index:0; animation:drift1 12s ease-in-out infinite; }
  body::after { content:''; position:fixed; bottom:-15%; left:-10%; width:50vw; height:50vw; background:radial-gradient(circle,rgba(212,240,224,0.5) 0%,transparent 65%); border-radius:50%; pointer-events:none; z-index:0; animation:drift2 16s ease-in-out infinite; }
  @keyframes drift1 { 0%,100%{transform:translate(0,0)} 50%{transform:translate(-30px,20px)} }
  @keyframes drift2 { 0%,100%{transform:translate(0,0)} 50%{transform:translate(20px,-30px)} }

  .leaf-bg { position:fixed; inset:0; background-image:url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%232e9e5b' fill-opacity='0.04'%3E%3Cpath d='M50 50c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10s-10-4.477-10-10 4.477-10 10-10zM10 10c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10S0 25.523 0 20s4.477-10 10-10z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); pointer-events:none; z-index:0; }

  .header { position:fixed; top:0; left:0; width:100%; z-index:1000; padding:16px 60px; background:rgba(244,250,246,0.8); backdrop-filter:blur(20px); border-bottom:1px solid var(--border); }
  .nav-container { display:flex; justify-content:space-between; align-items:center; }
  .logo-section { display:flex; align-items:center; gap:10px; cursor:pointer; text-decoration:none; }
  .site-title { font-family:'Playfair Display',serif; font-size:22px; font-weight:700; color:var(--green-dark); letter-spacing:0.3px; }
  .navbar ul { display:flex; align-items:center; list-style:none; gap:2px; }
  .nav-link { font-size:14px; font-weight:500; color:var(--text-mid); padding:7px 14px; border-radius:50px; text-decoration:none; transition:0.2s; }
  .nav-link:hover { color:var(--green-dark); background:var(--green-light); }
  .nav-cta { font-size:14px; font-weight:600; color:var(--white); background:var(--green); padding:8px 20px; border-radius:50px; text-decoration:none; transition:0.25s; box-shadow:0 4px 16px var(--green-glow); }
  .nav-cta:hover { background:var(--green-dark); transform:translateY(-1px); }

  .login-section { position:relative; z-index:1; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:100px 24px 60px; gap:60px; }

  .login-deco { display:none; flex-direction:column; gap:20px; max-width:340px; }
  @media(min-width:960px){ .login-deco{display:flex;} }
  .deco-headline { font-family:'Playfair Display',serif; font-size:48px; font-weight:900; line-height:1.05; color:var(--text); }
  .deco-headline em { color:var(--green); font-style:normal; }
  .deco-sub { color:var(--muted); font-size:15px; line-height:1.8; }
  .deco-stats { display:flex; gap:24px; margin-top:10px; }
  .deco-stat { border-left:3px solid var(--green); padding-left:14px; }
  .deco-stat strong { display:block; font-family:'Playfair Display',serif; font-size:28px; color:var(--green-dark); }
  .deco-stat span { font-size:12px; color:var(--muted); }

  .login-card { position:relative; width:100%; max-width:420px; background:var(--white); border:1px solid var(--border); border-radius:28px; padding:48px 40px 44px; animation:slideUp 0.7s cubic-bezier(0.34,1.56,0.64,1) both; box-shadow:0 0 0 6px rgba(212,240,224,0.5),0 24px 80px rgba(46,158,91,0.1),0 4px 20px rgba(0,0,0,0.06); }
  @keyframes slideUp { from{opacity:0;transform:translateY(40px) scale(0.97)} to{opacity:1;transform:translateY(0) scale(1)} }
  .login-card::before { content:'🌿'; position:absolute; top:-18px; right:28px; font-size:36px; filter:drop-shadow(0 4px 8px rgba(46,158,91,0.2)); animation:sway 4s ease-in-out infinite; }
  @keyframes sway { 0%,100%{transform:rotate(-8deg)} 50%{transform:rotate(8deg)} }

  .badge { display:inline-flex; align-items:center; gap:7px; background:var(--green-light); border:1px solid var(--border-strong); border-radius:50px; padding:5px 14px; font-size:11px; font-weight:600; color:var(--green-dark); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:20px; }
  .badge-dot { width:6px;height:6px;border-radius:50%;background:var(--green);animation:pulse 2s infinite; }
  @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.5;transform:scale(0.7)} }

  .login-card h2 { font-family:'Playfair Display',serif; font-size:2.2rem; font-weight:700; line-height:1.1; color:var(--text); margin-bottom:6px; }
  .login-card > p { color:var(--muted); font-size:14px; margin-bottom:32px; }

  .input-group { position:relative; margin-bottom:18px; }
  .input-group input { width:100%; background:var(--cream); border:1.5px solid var(--border); border-radius:14px; padding:18px 16px 8px; font-family:'Jost',sans-serif; font-size:0.95rem; color:var(--text); outline:none; transition:border-color 0.25s,box-shadow 0.25s,background 0.25s; }
  .input-group input:focus { border-color:var(--green); background:var(--white); box-shadow:0 0 0 4px var(--green-light); }
  .input-group label { position:absolute; top:50%; left:16px; transform:translateY(-50%); font-size:14px; color:var(--muted); pointer-events:none; transition:0.2s; }
  .input-group input:focus + label, .input-group input:not(:placeholder-shown) + label { top:10px; font-size:10px; color:var(--green); letter-spacing:0.08em; text-transform:uppercase; }
  .input-group input::placeholder { color:transparent; }

  .pass-wrap { position:relative; }
  .toggle-pass { position:absolute; right:14px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:var(--muted); font-size:1rem; padding:4px; transition:color 0.2s; }
  .toggle-pass:hover { color:var(--green); }

  .forgot { display:block; text-align:right; font-size:12px; color:var(--green); text-decoration:none; margin-top:-10px; margin-bottom:26px; opacity:0.85; transition:opacity 0.2s; }
  .forgot:hover { opacity:1; text-decoration:underline; }

  .login-btn { width:100%; padding:15px; background:linear-gradient(135deg,var(--green),var(--green-dark)); color:#fff; border:none; border-radius:14px; font-family:'Jost',sans-serif; font-size:0.95rem; font-weight:600; letter-spacing:0.05em; cursor:pointer; transition:transform 0.2s,box-shadow 0.2s; display:flex; align-items:center; justify-content:center; gap:8px; box-shadow:0 8px 24px rgba(46,158,91,0.3); }
  .login-btn:hover { transform:translateY(-2px); box-shadow:0 12px 32px rgba(46,158,91,0.4); }
  .login-btn:active { transform:translateY(0); }
  .arrow { transition:transform 0.2s; }
  .login-btn:hover .arrow { transform:translateX(4px); }

  .error-msg { display:none; color:#dc2626; font-size:12px; margin-top:10px; text-align:center; background:rgba(220,38,38,0.07); border:1px solid rgba(220,38,38,0.2); border-radius:10px; padding:9px 12px; }
  .error-msg.show { display:block; }

  .register-link { text-align:center; margin-top:24px; font-size:13px; color:var(--muted); }
  .register-link a { color:var(--green); text-decoration:none; font-weight:600; }
  .register-link a:hover { text-decoration:underline; }

  .divider { display:flex; align-items:center; gap:12px; margin:22px 0; color:var(--muted); font-size:12px; }
  .divider::before,.divider::after { content:''; flex:1; height:1px; background:var(--border); }

  .social-row { display:flex; gap:12px; }
  .social-btn { flex:1; padding:11px; border-radius:12px; border:1.5px solid var(--border); background:var(--cream); cursor:pointer; font-size:13px; color:var(--text-mid); font-family:'Jost',sans-serif; transition:0.2s; display:flex; align-items:center; justify-content:center; gap:6px; }
  .social-btn:hover { border-color:var(--green); background:var(--green-light); color:var(--green-dark); }

  /* Google picker modal */
  .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); backdrop-filter:blur(4px); z-index:9000; align-items:center; justify-content:center; }
  .modal-overlay.open { display:flex; }
  .modal-box { background:#fff; border-radius:24px; padding:36px 32px 28px; width:380px; max-width:95vw; box-shadow:0 24px 80px rgba(0,0,0,0.18); animation:slideUp 0.4s cubic-bezier(0.34,1.56,0.64,1) both; }
  .modal-box h3 { font-family:'Playfair Display',serif; font-size:20px; margin-bottom:6px; color:#111; }
  .modal-box p { font-size:13px; color:#666; margin-bottom:22px; }
  .google-account { display:flex; align-items:center; gap:14px; padding:14px 16px; border:1.5px solid #e5e7eb; border-radius:14px; cursor:pointer; transition:0.2s; margin-bottom:10px; }
  .google-account:hover { border-color:var(--green); background:var(--green-light); }
  .google-avatar { width:42px; height:42px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:18px; font-weight:700; color:#fff; flex-shrink:0; }
  .google-account-info { flex:1; }
  .google-account-name { font-size:14px; font-weight:600; color:#111; }
  .google-account-email { font-size:12px; color:#666; }
  .modal-cancel { width:100%; margin-top:14px; padding:10px; border:none; background:none; color:#999; font-size:13px; cursor:pointer; border-radius:10px; font-family:'Jost',sans-serif; transition:0.2s; }
  .modal-cancel:hover { background:#f5f5f5; color:#555; }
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
        <li><a href="L.php" class="nav-cta">Login →</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="login-section">
  <div class="login-deco">
    <div class="deco-headline">Recycle.<br><em>Responsibly.</em><br>Together.</div>
    <p class="deco-sub">Join thousands of Indians making a positive impact by recycling electronics the right way — safely, responsibly, and with real rewards.</p>
    <div class="deco-stats">
      <div class="deco-stat"><strong>50K+</strong><span>Active Users</span></div>
      <div class="deco-stat"><strong>12T</strong><span>E-Waste Recycled</span></div>
      <div class="deco-stat"><strong>100%</strong><span>Certified Safe</span></div>
    </div>
  </div>

  <div class="login-card">
    <div class="badge"><span class="badge-dot"></span> E-Waste Platform · India</div>
    <h2>Welcome Back</h2>
    <p>Login to your GreenTech Recycle Hub account</p>

    <form id="loginForm">
      <div class="input-group">
        <input type="text" id="loginUser" placeholder=" " required autocomplete="username">
        <label for="loginUser">Email or Username</label>
      </div>

      <div class="input-group pass-wrap">
        <input type="password" id="loginPass" placeholder=" " required autocomplete="current-password">
        <label for="loginPass">Password</label>
        <button type="button" class="toggle-pass" onclick="togglePassword()">👁</button>
      </div>

      <a href="#" class="forgot">Forgot password?</a>

      <button type="submit" class="login-btn">
        Login <span class="arrow">→</span>
      </button>

      <div class="error-msg" id="errorMsg">
        ⚠ Please enter your email and password to continue.
      </div>
    </form>

    <div class="divider">or continue with</div>

    <div class="social-row">
      <button class="social-btn" onclick="openGoogleModal()">
        <svg width="18" height="18" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
        Google
      </button>
      <button class="social-btn">📧 OTP Login</button>
    </div>

    <p class="register-link">Don't have an account? <a href="R.php">Register now</a></p>
  </div>
</section>

<!-- Google Account Picker Modal -->
<div class="modal-overlay" id="googleModal">
  <div class="modal-box">
    <h3>Choose an account</h3>
    <p>to continue to GreenTech Recycle Hub</p>

    <div class="google-account" onclick="googleLogin('Chetan Hadimani', 'chetan.h@gmail.com', '#2e9e5b')">
      <div class="google-avatar" style="background:linear-gradient(135deg,#2e9e5b,#1a6e3c)">CH</div>
      <div class="google-account-info">
        <div class="google-account-name">Chetan Hadimani</div>
        <div class="google-account-email">chetan.h@gmail.com</div>
      </div>
      <span>›</span>
    </div>

    <div class="google-account" onclick="googleLogin('Ananya Rao', 'ananya.rao@gmail.com', '#4285F4')">
      <div class="google-avatar" style="background:linear-gradient(135deg,#4285F4,#1a56db)">AR</div>
      <div class="google-account-info">
        <div class="google-account-name">Ananya Rao</div>
        <div class="google-account-email">ananya.rao@gmail.com</div>
      </div>
      <span>›</span>
    </div>

    <div class="google-account" onclick="googleLogin('Use another account', '', '#999')">
      <div class="google-avatar" style="background:#e5e7eb;color:#555">+</div>
      <div class="google-account-info">
        <div class="google-account-name">Use another account</div>
        <div class="google-account-email">Sign in with a different Google account</div>
      </div>
      <span>›</span>
    </div>

    <button class="modal-cancel" onclick="closeGoogleModal()">Cancel</button>
  </div>
</div>

<script>
function togglePassword() {
  const pass = document.getElementById('loginPass');
  pass.type = pass.type === 'password' ? 'text' : 'password';
}

document.getElementById('loginForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const user = document.getElementById('loginUser').value.trim();
  const pass = document.getElementById('loginPass').value.trim();
  const err = document.getElementById('errorMsg');
  if (!user || !pass) {
    err.classList.add('show');
  } else {
    err.classList.remove('show');
    // Save user session
    const name = user.includes('@') ? user.split('@')[0] : user;
    const displayName = name.charAt(0).toUpperCase() + name.slice(1) + ' H.';
    localStorage.setItem('gt_user', JSON.stringify({
      name: displayName,
      email: user.includes('@') ? user : user + '@greentech.in'
    }));
    window.location.href = 'A.php';
  }
});

function openGoogleModal() {
  document.getElementById('googleModal').classList.add('open');
}
function closeGoogleModal() {
  document.getElementById('googleModal').classList.remove('open');
}
function googleLogin(name, email, color) {
  if (!email) { closeGoogleModal(); return; }
  localStorage.setItem('gt_user', JSON.stringify({ name, email }));
  window.location.href = 'A.php';
}

// Close modal on overlay click
document.getElementById('googleModal').addEventListener('click', function(e) {
  if (e.target === this) closeGoogleModal();
});
</script>
</body>
</html>