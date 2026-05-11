<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - GreenTech</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --green: #2e9e5b;
    --green-dark: #1a6e3c;
    --green-light: rgba(46,158,91,0.10);
    --green-glow: rgba(46,158,91,0.2);
    --cream: #f4faf6;
    --white: #ffffff;
    --text: #0d2e1a;
    --text-mid: #2d5a3e;
    --muted: rgba(13,46,26,0.45);
    --border: rgba(46,158,91,0.2);
    --border-strong: rgba(46,158,91,0.4);
  }

  html, body { min-height:100%; background:var(--cream); color:var(--text); font-family:'Jost',sans-serif; overflow-x:hidden; }

  body::before { content:''; position:fixed; top:-20%; right:-10%; width:60vw; height:60vw; background:radial-gradient(circle,rgba(168,213,181,0.4) 0%,transparent 65%); border-radius:50%; pointer-events:none; z-index:0; animation:drift1 12s ease-in-out infinite; }
  body::after { content:''; position:fixed; bottom:-15%; left:-10%; width:50vw; height:50vw; background:radial-gradient(circle,rgba(212,240,224,0.5) 0%,transparent 65%); border-radius:50%; pointer-events:none; z-index:0; animation:drift2 16s ease-in-out infinite; }
  @keyframes drift1 { 0%,100%{transform:translate(0,0)} 50%{transform:translate(-30px,20px)} }
  @keyframes drift2 { 0%,100%{transform:translate(0,0)} 50%{transform:translate(20px,-30px)} }

  .leaf-bg { position:fixed; inset:0; background-image:url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%232e9e5b' fill-opacity='0.04'%3E%3Cpath d='M50 50c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10s-10-4.477-10-10 4.477-10 10-10zM10 10c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10S0 25.523 0 20s4.477-10 10-10z'/%3E%3C/g%3E%3C/svg%3E"); pointer-events:none; z-index:0; }

  /* HEADER */
  .header { position:fixed; top:0; left:0; width:100%; z-index:1000; padding:16px 60px; background:rgba(244,250,246,0.82); backdrop-filter:blur(20px); border-bottom:1px solid var(--border); }
  .nav-container { display:flex; justify-content:space-between; align-items:center; }
  .logo-section { display:flex; align-items:center; gap:10px; cursor:pointer; text-decoration:none; }
  .site-title { font-family:'Playfair Display',serif; font-size:22px; font-weight:700; color:var(--green-dark); }
  .navbar ul { display:flex; align-items:center; list-style:none; gap:2px; }
  .nav-link { font-size:14px; font-weight:500; color:var(--text-mid); padding:7px 14px; border-radius:50px; text-decoration:none; transition:0.2s; }
  .nav-link:hover { color:var(--green-dark); background:var(--green-light); }
  .nav-cta { font-size:14px; font-weight:600; color:var(--white); background:var(--green); padding:8px 20px; border-radius:50px; text-decoration:none; transition:0.25s; box-shadow:0 4px 16px var(--green-glow); }
  .nav-cta:hover { background:var(--green-dark); transform:translateY(-1px); }

  /* SECTION */
  .login-section { position:relative; z-index:1; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:100px 24px 60px; }

  /* CARD */
  .login-card { width:100%; max-width:480px; background:var(--white); border:1px solid var(--border); border-radius:28px; padding:44px 40px; animation:slideUp 0.7s cubic-bezier(0.34,1.56,0.64,1) both; box-shadow:0 0 0 6px rgba(212,240,224,0.45),0 24px 80px rgba(46,158,91,0.09),0 4px 20px rgba(0,0,0,0.05); position:relative; }
  @keyframes slideUp { from{opacity:0;transform:translateY(40px) scale(0.97)} to{opacity:1;transform:none} }
  .login-card::before { content:'🌱'; position:absolute; top:-18px; right:28px; font-size:36px; filter:drop-shadow(0 4px 8px rgba(46,158,91,0.2)); animation:sway 4s ease-in-out infinite; }
  @keyframes sway { 0%,100%{transform:rotate(-8deg)} 50%{transform:rotate(8deg)} }

  .login-card h2 { font-family:'Playfair Display',serif; font-size:2rem; font-weight:700; color:var(--text); margin-bottom:4px; }
  .login-card > p { color:var(--muted); font-size:14px; margin-bottom:26px; }

  /* AVATAR */
  .avatar-upload { display:flex; flex-direction:column; align-items:center; gap:10px; margin-bottom:24px; }
  .avatar-ring { width:84px; height:84px; border-radius:50%; border:2.5px solid var(--green); box-shadow:0 0 0 4px rgba(46,158,91,0.12); overflow:hidden; cursor:pointer; position:relative; background:var(--green-light); transition:box-shadow 0.2s; }
  .avatar-ring:hover { box-shadow:0 0 0 4px rgba(46,158,91,0.25); }
  .avatar-placeholder { width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:4px; color:var(--green); font-size:11px; font-weight:600; }
  .avatar-overlay { display:none; position:absolute; inset:0; background:rgba(46,158,91,0.6); color:#fff; font-size:20px; align-items:center; justify-content:center; border-radius:50%; }
  .avatar-ring:hover .avatar-overlay { display:flex; }
  #avatarPreview { width:100%; height:100%; object-fit:cover; }
  .avatar-hint { font-size:12px; color:var(--muted); }
  .remove-photo-btn { font-size:12px; color:#dc2626; background:none; border:none; cursor:pointer; text-decoration:underline; }

  /* FORM */
  .form-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
  .input-group { position:relative; margin-bottom:16px; }
  .input-group input { width:100%; background:var(--cream); border:1.5px solid var(--border); border-radius:12px; padding:18px 14px 8px; font-family:'Jost',sans-serif; font-size:0.93rem; color:var(--text); outline:none; transition:0.25s; }
  .input-group input:focus { border-color:var(--green); background:var(--white); box-shadow:0 0 0 4px var(--green-light); }
  .input-group label { position:absolute; top:50%; left:14px; transform:translateY(-50%); font-size:13px; color:var(--muted); pointer-events:none; transition:0.2s; }
  .input-group input:focus + label, .input-group input:not(:placeholder-shown) + label { top:10px; font-size:10px; color:var(--green); letter-spacing:0.08em; text-transform:uppercase; }
  .input-group input::placeholder { color:transparent; }

  /* STRENGTH */
  .strength-bar { height:4px; border-radius:4px; background:#e5e7eb; margin-top:6px; overflow:hidden; }
  .strength-fill { height:100%; border-radius:4px; transition:width 0.4s, background 0.4s; width:0%; }
  .strength-label { font-size:11px; color:var(--muted); margin-top:4px; }

  /* BUTTONS */
  .login-btn { width:100%; padding:14px; background:linear-gradient(135deg,var(--green),var(--green-dark)); color:#fff; border:none; border-radius:14px; font-family:'Jost',sans-serif; font-size:0.95rem; font-weight:600; cursor:pointer; transition:0.2s; box-shadow:0 8px 24px rgba(46,158,91,0.28); margin-bottom:14px; }
  .login-btn:hover { transform:translateY(-2px); box-shadow:0 12px 32px rgba(46,158,91,0.38); }

  .google-btn { display:flex; align-items:center; justify-content:center; gap:10px; width:100%; padding:13px; border-radius:14px; border:1.5px solid var(--border); background:var(--cream); cursor:pointer; font-family:'Jost',sans-serif; font-size:14px; color:var(--text-mid); font-weight:500; transition:0.2s; margin-bottom:18px; }
  .google-btn:hover { border-color:var(--green); background:var(--green-light); color:var(--green-dark); }

  .error-msg { display:none; color:#dc2626; font-size:12px; margin-bottom:12px; text-align:center; background:rgba(220,38,38,0.07); border:1px solid rgba(220,38,38,0.15); border-radius:10px; padding:9px 12px; }
  .error-msg.show { display:block; }

  .register-link { text-align:center; font-size:13px; color:var(--muted); }
  .register-link a { color:var(--green); text-decoration:none; font-weight:600; }
  .register-link a:hover { text-decoration:underline; }

  /* GOOGLE MODAL */
  .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.42); backdrop-filter:blur(4px); z-index:9000; align-items:center; justify-content:center; }
  .modal-overlay.open { display:flex; }
  .modal-box { background:#fff; border-radius:24px; padding:36px 32px 28px; width:380px; max-width:95vw; box-shadow:0 24px 80px rgba(0,0,0,0.18); animation:slideUp 0.4s cubic-bezier(0.34,1.56,0.64,1) both; }
  .modal-box h3 { font-family:'Playfair Display',serif; font-size:20px; margin-bottom:6px; color:#111; }
  .modal-box p { font-size:13px; color:#666; margin-bottom:22px; }
  .google-account { display:flex; align-items:center; gap:14px; padding:14px 16px; border:1.5px solid #e5e7eb; border-radius:14px; cursor:pointer; transition:0.2s; margin-bottom:10px; }
  .google-account:hover { border-color:var(--green); background:var(--green-light); }
  .google-avatar { width:42px; height:42px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:17px; font-weight:700; color:#fff; flex-shrink:0; }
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
  <div class="login-card">
    <h2>Create Account</h2>
    <p>Join GreenTech Recycle Hub</p>

    <!-- Avatar upload -->
    <div class="avatar-upload">
      <div class="avatar-ring" id="avatarRing" onclick="document.getElementById('photoInput').click()">
        <img id="avatarPreview" src="" alt="Preview" style="display:none;" />
        <div class="avatar-placeholder" id="avatarPlaceholder">
          <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
            <circle cx="12" cy="13" r="4"/>
          </svg>
          <span>Photo</span>
        </div>
        <div class="avatar-overlay" id="avatarOverlay">✏️</div>
      </div>
      <input type="file" id="photoInput" name="profilePhoto" accept="image/*" style="display:none;" onchange="previewPhoto(event)">
      <p class="avatar-hint" id="photoHint">Click to upload profile photo</p>
      <button type="button" id="removePhotoBtn" class="remove-photo-btn" style="display:none;" onclick="removePhoto()">Remove</button>
    </div>

    <!-- Google Sign-in (first, prominent) -->
    <button type="button" class="google-btn" onclick="openGoogleModal()">
      <svg width="20" height="20" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
      Continue with Google
    </button>

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;color:var(--muted);font-size:12px;">
      <span style="flex:1;height:1px;background:var(--border);display:block;"></span>or register with email<span style="flex:1;height:1px;background:var(--border);display:block;"></span>
    </div>

    <form id="registerForm" action="register.php" method="POST" enctype="multipart/form-data">
      <div class="form-row">
        <div class="input-group">
          <input type="text" name="first_name" id="firstName" placeholder=" " required>
          <label for="firstName">First Name</label>
        </div>
        <div class="input-group">
          <input type="text" name="last_name" id="lastName" placeholder=" " required>
          <label for="lastName">Last Name</label>
        </div>
      </div>

      <div class="input-group">
        <input type="text" name="username" id="username" placeholder=" " required>
        <label for="username">Username</label>
      </div>

      <div class="input-group">
        <input type="email" name="email" id="email" placeholder=" " required>
        <label for="email">Email Address</label>
      </div>

      <div class="input-group">
        <input type="password" name="password" id="password" placeholder=" " required oninput="checkStrength(this.value)">
        <label for="password">Password</label>
      </div>
      <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
      <div class="strength-label" id="strengthLabel"></div>
      <br>

      <div class="input-group">
        <input type="password" name="confirm_password" id="confirmPass" placeholder=" " required>
        <label for="confirmPass">Confirm Password</label>
      </div>

      <div class="error-msg" id="errorMsg"></div>

      <button type="submit" name="register" class="login-btn">Create Account →</button>
    </form>

    <p class="register-link">Already have an account? <a href="L.php">Login</a></p>
  </div>
</section>

<!-- Google Account Picker Modal -->
<div class="modal-overlay" id="googleModal">
  <div class="modal-box">
    <h3>Choose an account</h3>
    <p>to continue to GreenTech Recycle Hub</p>

    <div class="google-account" onclick="googleRegister('Chetan Hadimani', 'chetan.h@gmail.com', '#2e9e5b')">
      <div class="google-avatar" style="background:linear-gradient(135deg,#2e9e5b,#1a6e3c)">CH</div>
      <div>
        <div class="google-account-name">Chetan Hadimani</div>
        <div class="google-account-email">chetan.h@gmail.com</div>
      </div>
      <span style="margin-left:auto">›</span>
    </div>

    <div class="google-account" onclick="googleRegister('Ananya Rao', 'ananya.rao@gmail.com', '#4285F4')">
      <div class="google-avatar" style="background:linear-gradient(135deg,#4285F4,#1a56db)">AR</div>
      <div>
        <div class="google-account-name">Ananya Rao</div>
        <div class="google-account-email">ananya.rao@gmail.com</div>
      </div>
      <span style="margin-left:auto">›</span>
    </div>

    <div class="google-account" onclick="promptNewGoogleAccount()">
      <div class="google-avatar" style="background:#e5e7eb;color:#555">+</div>
      <div>
        <div class="google-account-name">Use another account</div>
        <div class="google-account-email">Sign in with a different account</div>
      </div>
      <span style="margin-left:auto">›</span>
    </div>

    <button class="modal-cancel" onclick="closeGoogleModal()">Cancel</button>
  </div>
</div>

<script>
// Photo preview
function previewPhoto(e) {
  const file = e.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function(ev) {
    const preview = document.getElementById('avatarPreview');
    preview.src = ev.target.result;
    preview.style.display = 'block';
    document.getElementById('avatarPlaceholder').style.display = 'none';
    document.getElementById('photoHint').textContent = file.name;
    document.getElementById('removePhotoBtn').style.display = 'inline-block';
    localStorage.setItem('gt_avatar', ev.target.result);
  };
  reader.readAsDataURL(file);
}

function removePhoto() {
  document.getElementById('avatarPreview').style.display = 'none';
  document.getElementById('avatarPreview').src = '';
  document.getElementById('avatarPlaceholder').style.display = 'flex';
  document.getElementById('photoHint').textContent = 'Click to upload profile photo';
  document.getElementById('removePhotoBtn').style.display = 'none';
  document.getElementById('photoInput').value = '';
  localStorage.removeItem('gt_avatar');
}

// Password strength
function checkStrength(val) {
  const fill = document.getElementById('strengthFill');
  const label = document.getElementById('strengthLabel');
  let score = 0;
  if (val.length >= 8) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  const levels = [
    { w: '25%', color: '#ef4444', text: 'Weak' },
    { w: '50%', color: '#f59e0b', text: 'Fair' },
    { w: '75%', color: '#3b82f6', text: 'Good' },
    { w: '100%', color: '#22c55e', text: 'Strong' },
  ];
  const l = levels[score - 1] || { w: '0%', color: '', text: '' };
  fill.style.width = l.w;
  fill.style.background = l.color;
  label.textContent = l.text ? 'Strength: ' + l.text : '';
  label.style.color = l.color;
}

// Form submit → save session & go to admin
document.getElementById('registerForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const first = document.getElementById('firstName').value.trim();
  const last = document.getElementById('lastName').value.trim();
  const email = document.getElementById('email').value.trim();
  const pass = document.getElementById('password').value;
  const conf = document.getElementById('confirmPass').value;
  const err = document.getElementById('errorMsg');

  if (pass !== conf) {
    err.textContent = '⚠ Passwords do not match.';
    err.classList.add('show');
    return;
  }
  if (pass.length < 6) {
    err.textContent = '⚠ Password must be at least 6 characters.';
    err.classList.add('show');
    return;
  }
  err.classList.remove('show');

  localStorage.setItem('gt_user', JSON.stringify({
    name: first + ' ' + last,
    email: email
  }));
  window.location.href = 'A.php';
});

// Google modal
function openGoogleModal() { document.getElementById('googleModal').classList.add('open'); }
function closeGoogleModal() { document.getElementById('googleModal').classList.remove('open'); }

function googleRegister(name, email) {
  localStorage.setItem('gt_user', JSON.stringify({ name, email }));
  window.location.href = 'A.php';
}

function promptNewGoogleAccount() {
  const email = prompt('Enter your Google email:');
  if (!email || !email.includes('@')) return;
  const name = email.split('@')[0].replace(/\./g,' ').replace(/\b\w/g, c => c.toUpperCase());
  googleRegister(name, email);
}

document.getElementById('googleModal').addEventListener('click', function(e) {
  if (e.target === this) closeGoogleModal();
});
</script>
</body>
</html>