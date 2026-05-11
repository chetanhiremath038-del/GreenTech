<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sell E-Waste — GreenTech</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,900;1,700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{
  --cream:#f2faf5;--mint:#d4f0e1;--sage:#a8d5b8;
  --green:#2e9e5b;--green-dark:#1a6e3c;--green-mid:#3db870;
  --green-light:rgba(46,158,91,0.1);--green-glow:rgba(46,158,91,0.2);
  --border:rgba(46,158,91,0.2);--border-hi:rgba(46,158,91,0.38);
  --white:#ffffff;--text:#0c2718;--text-mid:#2a5039;--muted:rgba(12,39,24,0.5);
  --red:#dc2626;
}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{background:var(--cream);color:var(--text);font-family:'Jost',sans-serif;overflow-x:hidden;}

body::before{content:'';position:fixed;top:-80px;right:-80px;width:500px;height:500px;background:radial-gradient(circle,rgba(212,240,225,0.55) 0%,transparent 65%);border-radius:50%;pointer-events:none;z-index:0;animation:orb1 18s ease-in-out infinite;}
body::after{content:'';position:fixed;bottom:-100px;left:-80px;width:450px;height:450px;background:radial-gradient(circle,rgba(168,213,184,0.4) 0%,transparent 65%);border-radius:50%;pointer-events:none;z-index:0;animation:orb2 22s ease-in-out infinite;}
@keyframes orb1{0%,100%{transform:translate(0,0)}50%{transform:translate(-30px,20px)}}
@keyframes orb2{0%,100%{transform:translate(0,0)}50%{transform:translate(20px,-30px)}}

/* HEADER */
.header{position:fixed;top:0;left:0;width:100%;z-index:1000;padding:0 60px;height:74px;background:rgba(242,250,245,0.85);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);display:flex;align-items:center;}
.nav-container{display:flex;justify-content:space-between;align-items:center;width:100%;}
.logo-section{display:flex;align-items:center;gap:10px;text-decoration:none;}
.site-title{font-family:'Playfair Display',serif;color:var(--green-dark);font-size:20px;font-weight:700;letter-spacing:0.5px;}
.navbar ul{display:flex;list-style:none;align-items:center;gap:2px;}
.nav-link{color:var(--text-mid);text-decoration:none;padding:7px 14px;border-radius:50px;font-size:14px;font-weight:500;transition:0.2s;}
.nav-link:hover{color:var(--green-dark);background:var(--green-light);}
.nav-cta{background:var(--green)!important;color:#fff!important;font-weight:600!important;border-radius:50px!important;padding:8px 20px!important;text-decoration:none;box-shadow:0 4px 14px var(--green-glow);transition:0.25s;}
.nav-cta:hover{background:var(--green-dark)!important;transform:translateY(-1px);}
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:8px;background:none;border:none;}
.hamburger span{display:block;width:24px;height:2px;background:var(--green-dark);border-radius:2px;transition:0.3s;}

/* HERO */
.sell-hero{
  position:relative;z-index:1;
  padding:130px 60px 70px;
  background:linear-gradient(160deg,var(--cream) 0%,var(--mint) 60%,rgba(168,213,184,0.4) 100%);
  text-align:center;overflow:hidden;
}
.sell-hero::before{
  content:'';position:absolute;inset:0;
  background-image:radial-gradient(circle,rgba(46,158,91,0.1) 1px,transparent 1px);
  background-size:24px 24px;
  mask-image:radial-gradient(ellipse at center,black 20%,transparent 70%);
}
.hero-badge{
  position:relative;z-index:1;
  display:inline-flex;align-items:center;gap:8px;
  background:var(--white);border:1.5px solid var(--border-hi);
  border-radius:50px;padding:6px 18px;
  font-size:11px;color:var(--green-dark);font-weight:700;
  letter-spacing:1.5px;text-transform:uppercase;margin-bottom:22px;
  box-shadow:0 4px 20px rgba(46,158,91,0.1);
  animation:fadeUp 0.6s ease both;
}
.hero-badge::before{content:'';width:7px;height:7px;background:var(--green);border-radius:50%;animation:pulse 2s infinite;}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:0.4;transform:scale(0.7)}}
@keyframes fadeUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)}}
.hero-title{
  position:relative;z-index:1;
  font-family:'Playfair Display',serif;
  font-size:clamp(38px,5.5vw,66px);font-weight:900;line-height:1.08;
  margin-bottom:14px;color:var(--text);animation:fadeUp 0.7s 0.1s ease both;
}
.hero-title em{color:var(--green);font-style:italic;}
.hero-sub{
  position:relative;z-index:1;
  color:var(--muted);font-size:16px;max-width:440px;margin:0 auto 0;
  line-height:1.8;animation:fadeUp 0.7s 0.2s ease both;
}

/* STEPS BAR */
.steps-bar{
  position:relative;z-index:1;
  display:flex;align-items:center;justify-content:center;
  gap:0;padding:28px 40px;
  background:var(--white);border-bottom:1px solid var(--border);
  flex-wrap:wrap;gap:10px;
}
.step{
  display:flex;align-items:center;gap:12px;
  padding:10px 20px;border-radius:50px;
  border:1.5px solid var(--border);background:var(--cream);
  transition:0.3s;
}
.step.active{
  background:var(--green);border-color:var(--green);
  box-shadow:0 4px 18px var(--green-glow);
}
.step-num{
  font-family:'Playfair Display',serif;font-size:16px;font-weight:900;
  color:var(--muted);
}
.step.active .step-num{color:#fff;}
.step-label{font-size:13px;font-weight:600;color:var(--muted);}
.step.active .step-label{color:#fff;}
.step-line{width:40px;height:2px;background:var(--border);border-radius:1px;}

/* MAIN LAYOUT */
.sell-section{position:relative;z-index:1;padding:50px 60px 80px;}
.sell-layout{
  display:grid;grid-template-columns:300px 1fr;gap:28px;
  max-width:1100px;margin:0 auto;
}

/* INFO PANEL */
.info-panel{display:flex;flex-direction:column;gap:20px;}
.info-card{
  background:var(--white);border:1.5px solid var(--border);
  border-radius:22px;padding:28px 24px;
  box-shadow:0 4px 24px rgba(46,158,91,0.07);
}
.info-icon{font-size:32px;margin-bottom:14px;}
.info-card h3{font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:var(--text);margin-bottom:16px;}
.info-list{list-style:none;display:flex;flex-direction:column;gap:10px;}
.info-list li{display:flex;align-items:center;gap:10px;font-size:13.5px;color:var(--text-mid);}
.check{
  width:22px;height:22px;background:rgba(46,158,91,0.12);border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:11px;color:var(--green);flex-shrink:0;font-weight:700;
}

.eco-stat{
  background:var(--white);border:1.5px solid var(--border);
  border-radius:22px;padding:24px;text-align:center;
  box-shadow:0 4px 24px rgba(46,158,91,0.07);
}
.stat-ring{position:relative;display:inline-block;width:90px;height:90px;margin-bottom:10px;}
.stat-ring svg{width:100%;height:100%;transform:rotate(-90deg);}
.ring-bg{fill:none;stroke:var(--mint);stroke-width:6;}
.ring-fill{fill:none;stroke:var(--green);stroke-width:6;stroke-linecap:round;stroke-dasharray:213.6;stroke-dashoffset:4.3;}
.ring-label{
  position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);
  font-family:'Playfair Display',serif;font-size:22px;font-weight:900;color:var(--green);
}
.eco-stat p{font-size:13px;color:var(--muted);font-weight:600;letter-spacing:0.05em;}

.trust-badges{
  display:flex;flex-wrap:wrap;gap:8px;
}
.trust-badges span{
  background:var(--white);border:1.5px solid var(--border);border-radius:50px;
  padding:6px 14px;font-size:12px;color:var(--text-mid);font-weight:600;
}

/* FORM CARD */
.sell-card{
  background:var(--white);border:1.5px solid var(--border);
  border-radius:28px;padding:44px;
  box-shadow:0 8px 40px rgba(46,158,91,0.08);
}

/* FORM STEPS */
.form-step{display:none;}
.form-step.active{display:block;}

.step-header{margin-bottom:30px;}
.step-tag{
  display:inline-flex;align-items:center;
  background:var(--green-light);color:var(--green);
  font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;
  padding:4px 14px;border-radius:50px;margin-bottom:10px;
}
.step-header h2{font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:var(--text);margin-bottom:4px;}
.step-header p{color:var(--muted);font-size:14px;}

/* FIELDS */
.field-group{margin-bottom:18px;}
.field-group label{display:block;font-size:12px;font-weight:700;color:var(--text-mid);letter-spacing:0.08em;text-transform:uppercase;margin-bottom:7px;}
.optional{font-size:11px;color:var(--muted);text-transform:none;letter-spacing:0;font-weight:400;}
.input-wrap{
  position:relative;display:flex;align-items:center;
  background:var(--cream);border:1.5px solid var(--border);border-radius:14px;
  overflow:hidden;transition:0.2s;
}
.input-wrap:focus-within{border-color:var(--green);background:var(--white);box-shadow:0 0 0 4px var(--green-light);}
.input-icon{padding:0 12px 0 16px;font-size:16px;flex-shrink:0;}
.input-wrap input,.input-wrap select,.input-wrap textarea{
  flex:1;border:none;outline:none;background:transparent;
  font-family:'Jost',sans-serif;font-size:15px;color:var(--text);
  padding:14px 14px 14px 0;
}
.input-wrap input::placeholder,.input-wrap textarea::placeholder{color:var(--muted);}
.input-wrap textarea{resize:vertical;min-height:90px;padding-top:12px;}
.input-wrap select{cursor:pointer;color:var(--text);}
.field-error{display:block;font-size:11.5px;color:var(--red);margin-top:5px;min-height:16px;}

.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;}

/* PRICE ESTIMATOR */
.price-estimator{
  background:linear-gradient(135deg,rgba(46,158,91,0.08),rgba(46,158,91,0.03));
  border:1.5px solid var(--border-hi);border-radius:14px;
  padding:16px 20px;display:flex;justify-content:space-between;align-items:center;
  margin-bottom:18px;
}
.price-label{font-size:12px;font-weight:700;color:var(--text-mid);text-transform:uppercase;letter-spacing:0.08em;}
.price-value{font-family:'Playfair Display',serif;font-size:26px;font-weight:900;color:var(--green);}

/* UPLOAD */
.upload-area{
  border:2px dashed var(--border-hi);border-radius:16px;
  padding:28px;text-align:center;cursor:pointer;
  transition:0.25s;position:relative;overflow:hidden;background:var(--cream);
}
.upload-area:hover{border-color:var(--green);background:var(--green-light);}
.upload-icon{font-size:36px;margin-bottom:10px;}
.upload-area p{color:var(--text-mid);font-size:14px;margin-bottom:5px;}
.upload-link{color:var(--green);font-weight:600;text-decoration:underline;cursor:pointer;}
.upload-area small{color:var(--muted);font-size:12px;}
.preview{width:100%;border-radius:12px;margin-top:14px;display:none;object-fit:cover;max-height:200px;}
.remove-img{
  display:none;margin-top:10px;padding:7px 16px;border-radius:50px;
  border:1.5px solid var(--border);background:var(--cream);
  font-family:'Jost',sans-serif;font-size:13px;color:var(--muted);cursor:pointer;transition:0.2s;
}
.remove-img:hover{border-color:var(--red);color:var(--red);background:rgba(220,38,38,0.06);}

/* BUTTONS */
.btn-row{display:flex;justify-content:space-between;gap:14px;margin-top:24px;}
.back-btn{
  padding:13px 26px;border-radius:50px;
  border:1.5px solid var(--border);background:var(--cream);
  font-family:'Jost',sans-serif;font-size:14px;font-weight:600;
  color:var(--text-mid);cursor:pointer;transition:0.2s;
}
.back-btn:hover{border-color:var(--green);background:var(--green-light);color:var(--green-dark);}
.next-btn,.submit-btn{
  flex:1;padding:14px 28px;border-radius:50px;border:none;
  background:linear-gradient(135deg,var(--green),var(--green-dark));
  color:#fff;font-family:'Jost',sans-serif;font-size:15px;font-weight:600;
  cursor:pointer;transition:0.25s;box-shadow:0 8px 24px var(--green-glow);
}
.next-btn:hover,.submit-btn:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(46,158,91,0.35);}

/* SUCCESS */
.success-state{
  text-align:center;padding:20px;
}
.success-icon{font-size:56px;margin-bottom:18px;animation:bounce 0.6s ease both;}
@keyframes bounce{0%{transform:scale(0)}60%{transform:scale(1.15)}100%{transform:scale(1)}}
.success-state h2{font-family:'Playfair Display',serif;font-size:30px;font-weight:700;color:var(--text);margin-bottom:10px;}
.success-state p{color:var(--muted);font-size:15px;line-height:1.7;max-width:380px;margin:0 auto 20px;}
.success-details{
  background:var(--cream);border:1.5px solid var(--border);border-radius:16px;
  padding:20px;text-align:left;margin:20px 0;font-size:14px;color:var(--text-mid);
}

/* TOAST */
.toast{
  position:fixed;bottom:28px;right:28px;z-index:9999;
  background:var(--green-dark);color:#fff;
  padding:14px 22px;border-radius:50px;font-size:14px;
  box-shadow:0 8px 32px rgba(26,110,60,0.3);
  transform:translateY(80px);opacity:0;
  transition:0.4s cubic-bezier(0.34,1.56,0.64,1);
  display:flex;align-items:center;gap:10px;
}
.toast.show{transform:translateY(0);opacity:1;}

/* FOOTER */
.footer{background:var(--white);border-top:1px solid var(--border);padding:34px 60px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:18px;position:relative;z-index:1;}
.footer-title{font-family:'Playfair Display',serif;font-weight:700;color:var(--green-dark);font-size:18px;}
.footer-text{color:var(--muted);font-size:13px;margin-left:12px;}
.footer-links{display:flex;gap:22px;}
.footer-links a{color:var(--muted);text-decoration:none;font-size:13px;transition:0.2s;}
.footer-links a:hover{color:var(--green-dark);}

@media(max-width:900px){
  .sell-layout{grid-template-columns:1fr;}
  .info-panel{flex-direction:row;flex-wrap:wrap;}
  .info-card{flex:1;min-width:260px;}
  .eco-stat{min-width:160px;}
}
@media(max-width:768px){
  .header,.sell-section,.footer{padding-left:22px;padding-right:22px;}
  .hamburger{display:flex;}
  .navbar{display:none;}
  .sell-hero{padding:120px 22px 60px;}
  .sell-card{padding:26px 20px;}
  .grid-2{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<header class="header" id="header">
  <div class="nav-container">
    <a href="index.php" class="logo-section">
      <svg width="32" height="32" viewBox="0 0 36 36" fill="none">
        <path d="M18 3L33 12V24L18 33L3 24V12L18 3Z" stroke="#2e9e5b" stroke-width="1.5" fill="none"/>
        <path d="M18 9L27 14.5V23L18 27L9 23V14.5L18 9Z" fill="rgba(46,158,91,0.15)"/>
        <circle cx="18" cy="18" r="4" fill="#2e9e5b"/>
      </svg>
      <span class="site-title">GreenTech</span>
    </a>
    <nav class="navbar">
      <ul>
        <li><a href="index.php" class="nav-link">Home</a></li>
        <li><a href="Awareness.php" class="nav-link">Awareness</a></li>
        <li><a href="Sell.php" class="nav-link">Sell E-Waste</a></li>
        <li><a href="Buy_Product.php" class="nav-link">Buy Products</a></li>
        <li><a href="Centers.php" class="nav-link">Centers</a></li>
        <li><a href="L.php" class="nav-cta">Login →</a></li>
      </ul>
    </nav>
    <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
  </div>
</header>

<section class="sell-hero">
  <div class="hero-badge">♻️ Instant Pickup Available</div>
  <h1 class="hero-title">Turn E-Waste Into<br><em>Real Value</em></h1>
  <p class="hero-sub">Schedule a free pickup in under 2 minutes. We recycle responsibly.</p>
</section>

<div class="steps-bar">
  <div class="step active" data-step="1">
    <div class="step-num">01</div>
    <div class="step-label">Your Details</div>
  </div>
  <div class="step-line"></div>
  <div class="step" data-step="2">
    <div class="step-num">02</div>
    <div class="step-label">Device Info</div>
  </div>
  <div class="step-line"></div>
  <div class="step" data-step="3">
    <div class="step-num">03</div>
    <div class="step-label">Pickup & Media</div>
  </div>
</div>

<section class="sell-section">
  <div class="sell-layout">

    <aside class="info-panel">
      <div class="info-card">
        <div class="info-icon">🌍</div>
        <h3>Why Sell With Us?</h3>
        <ul class="info-list">
          <li><span class="check">✓</span> Free doorstep pickup</li>
          <li><span class="check">✓</span> Instant price estimate</li>
          <li><span class="check">✓</span> 100% certified recycling</li>
          <li><span class="check">✓</span> Same-day confirmation</li>
          <li><span class="check">✓</span> Eco-score rewards</li>
        </ul>
      </div>
      <div class="eco-stat">
        <div class="stat-ring">
          <svg viewBox="0 0 80 80">
            <circle cx="40" cy="40" r="34" class="ring-bg"/>
            <circle cx="40" cy="40" r="34" class="ring-fill"/>
          </svg>
          <span class="ring-label">98%</span>
        </div>
        <p>Eco Score</p>
      </div>
      <div class="trust-badges">
        <span>✅ Verified Safe</span>
        <span>🏆 Top Rated</span>
        <span>⚡ Fast Pickup</span>
      </div>
    </aside>

    <div class="sell-card" id="sellCard">

      <!-- STEP 1 -->
      <div class="form-step active" id="step1">
        <div class="step-header">
          <span class="step-tag">Step 01</span>
          <h2>Your Details</h2>
          <p>Let us know who you are</p>
        </div>
        <div class="field-group">
          <label>Full Name</label>
          <div class="input-wrap"><span class="input-icon">👤</span><input type="text" id="fullName" placeholder="e.g. Arjun Sharma" required></div>
          <span class="field-error" id="nameError"></span>
        </div>
        <div class="grid-2">
          <div class="field-group">
            <label>Phone Number</label>
            <div class="input-wrap"><span class="input-icon">📱</span><input type="tel" id="phone" placeholder="+91 98765 43210" required></div>
            <span class="field-error" id="phoneError"></span>
          </div>
          <div class="field-group">
            <label>Email Address</label>
            <div class="input-wrap"><span class="input-icon">✉️</span><input type="email" id="email" placeholder="you@email.com" required></div>
            <span class="field-error" id="emailError"></span>
          </div>
        </div>
        <button class="next-btn" id="toStep2">Continue →</button>
      </div>

      <!-- STEP 2 -->
      <div class="form-step" id="step2">
        <div class="step-header">
          <span class="step-tag">Step 02</span>
          <h2>Device Info</h2>
          <p>Tell us about your device</p>
        </div>
        <div class="field-group">
          <label>Device Name</label>
          <div class="input-wrap"><span class="input-icon">💻</span><input type="text" id="deviceName" placeholder="e.g. iPhone 11, Dell Laptop" required></div>
          <span class="field-error" id="deviceError"></span>
        </div>
        <div class="grid-2">
          <div class="field-group">
            <label>Category</label>
            <div class="input-wrap select-wrap"><span class="input-icon">🗂️</span>
              <select id="category" required onchange="updatePrice()">
                <option value="">Select category</option>
                <option value="mobile">Mobile</option>
                <option value="laptop">Laptop</option>
                <option value="accessories">Accessories</option>
                <option value="battery">Battery</option>
                <option value="tv">TV / Monitor</option>
                <option value="fridge">Refrigerator</option>
                <option value="other">Other</option>
              </select>
            </div>
            <span class="field-error" id="categoryError"></span>
          </div>
          <div class="field-group">
            <label>Condition</label>
            <div class="input-wrap select-wrap"><span class="input-icon">🔍</span>
              <select id="condition" required onchange="updatePrice()">
                <option value="">Select condition</option>
                <option value="working">Working</option>
                <option value="partial">Partially Working</option>
                <option value="broken">Not Working</option>
              </select>
            </div>
            <span class="field-error" id="conditionError"></span>
          </div>
        </div>
        <div class="price-estimator" id="priceEstimator">
          <span class="price-label">Estimated Value</span>
          <span class="price-value" id="priceValue">— ₹</span>
        </div>
        <div class="field-group">
          <label>Expected Price <span class="optional">(optional)</span></label>
          <div class="input-wrap"><span class="input-icon">₹</span><input type="number" id="expectedPrice" placeholder="Your asking price"></div>
        </div>
        <div class="field-group">
          <label>Description <span class="optional">(optional)</span></label>
          <div class="input-wrap"><textarea id="description" placeholder="Any extra details about the device…"></textarea></div>
        </div>
        <div class="btn-row">
          <button class="back-btn" id="toStep1Back">← Back</button>
          <button class="next-btn" id="toStep3">Continue →</button>
        </div>
      </div>

      <!-- STEP 3 -->
      <div class="form-step" id="step3">
        <div class="step-header">
          <span class="step-tag">Step 03</span>
          <h2>Pickup & Media</h2>
          <p>Where should we pick up?</p>
        </div>
        <div class="field-group">
          <label>Pickup Address</label>
          <div class="input-wrap"><span class="input-icon">📍</span><textarea id="address" placeholder="House / Flat / Street…" required></textarea></div>
          <span class="field-error" id="addressError"></span>
        </div>
        <div class="grid-2">
          <div class="field-group">
            <label>City</label>
            <div class="input-wrap"><span class="input-icon">🌆</span><input type="text" id="city" placeholder="Bengaluru" required></div>
            <span class="field-error" id="cityError"></span>
          </div>
          <div class="field-group">
            <label>Pincode</label>
            <div class="input-wrap"><span class="input-icon">🔢</span><input type="text" id="pincode" placeholder="560001" required></div>
            <span class="field-error" id="pincodeError"></span>
          </div>
        </div>
        <div class="field-group">
          <label>Preferred Pickup Date</label>
          <div class="input-wrap"><span class="input-icon">📅</span><input type="date" id="pickupDate" required></div>
          <span class="field-error" id="dateError"></span>
        </div>
        <div class="upload-area" id="uploadArea" onclick="document.getElementById('imageUpload').click()">
          <div class="upload-icon">📸</div>
          <p>Drop device image here or <span class="upload-link">browse</span></p>
          <small>JPG, PNG up to 10MB</small>
          <input type="file" id="imageUpload" accept="image/*" hidden>
          <img id="previewImage" class="preview" alt="Preview">
          <button class="remove-img" id="removeImg" style="display:none" onclick.stop="removeImage(event)">✕ Remove</button>
        </div>
        <div class="field-group" style="margin-top:14px">
          <label>Upload Video <span class="optional">(optional)</span></label>
          <div class="input-wrap"><span class="input-icon">🎥</span><input type="file" accept="video/*" id="videoUpload" style="color:var(--muted)"></div>
        </div>
        <div class="btn-row">
          <button class="back-btn" id="toStep2Back">← Back</button>
          <button class="submit-btn" id="submitBtn">Request Pickup ♻️</button>
        </div>
      </div>

      <!-- SUCCESS -->
      <div class="success-state" id="successState" style="display:none">
        <div class="success-icon">✅</div>
        <h2>Pickup Requested!</h2>
        <p>Our team will contact you within <strong>2 hours</strong> to confirm your slot.</p>
        <div class="success-details" id="successDetails"></div>
        <a href="Home.php" class="next-btn" style="display:inline-block;text-decoration:none;text-align:center;margin-top:10px;">Back to Home →</a>
      </div>

    </div>
  </div>
</section>

<div class="toast" id="toast"></div>

<footer class="footer">
  <div style="display:flex;align-items:center;">
    <span class="footer-title">GreenTech</span>
    <span class="footer-text">© 2026 GreenTech Recycle Hub</span>
  </div>
  <div class="footer-links">
    <a href="Awareness.php">Awareness</a>
    <a href="Centers.php">Centers</a>
    <a href="Sell.php">Sell</a>
    <a href="Buy_Product.php">Buy</a>
  </div>
</footer>

<script>
// Step navigation
function setStep(n){
  document.querySelectorAll('.form-step').forEach(s=>s.classList.remove('active'));
  document.getElementById('step'+n).classList.add('active');
  document.querySelectorAll('.step[data-step]').forEach(s=>{
    s.classList.remove('active');
    if(+s.dataset.step===n)s.classList.add('active');
  });
}

function showError(id,msg){document.getElementById(id).textContent=msg;}
function clearError(id){document.getElementById(id).textContent='';}

document.getElementById('toStep2').addEventListener('click',()=>{
  const name=document.getElementById('fullName').value.trim();
  const phone=document.getElementById('phone').value.trim();
  const email=document.getElementById('email').value.trim();
  let ok=true;
  if(!name){showError('nameError','Please enter your full name.');ok=false;}else clearError('nameError');
  if(!phone){showError('phoneError','Phone number is required.');ok=false;}else clearError('phoneError');
  if(!email||!email.includes('@')){showError('emailError','Valid email required.');ok=false;}else clearError('emailError');
  if(ok)setStep(2);
});

document.getElementById('toStep1Back').addEventListener('click',()=>setStep(1));

document.getElementById('toStep3').addEventListener('click',()=>{
  const dev=document.getElementById('deviceName').value.trim();
  const cat=document.getElementById('category').value;
  const cond=document.getElementById('condition').value;
  let ok=true;
  if(!dev){showError('deviceError','Device name required.');ok=false;}else clearError('deviceError');
  if(!cat){showError('categoryError','Please select a category.');ok=false;}else clearError('categoryError');
  if(!cond){showError('conditionError','Please select condition.');ok=false;}else clearError('conditionError');
  if(ok)setStep(3);
});

document.getElementById('toStep2Back').addEventListener('click',()=>setStep(2));

document.getElementById('submitBtn').addEventListener('click',()=>{
  const addr=document.getElementById('address').value.trim();
  const city=document.getElementById('city').value.trim();
  const pin=document.getElementById('pincode').value.trim();
  const date=document.getElementById('pickupDate').value;
  let ok=true;
  if(!addr){showError('addressError','Address required.');ok=false;}else clearError('addressError');
  if(!city){showError('cityError','City required.');ok=false;}else clearError('cityError');
  if(!pin||pin.length<6){showError('pincodeError','Valid pincode required.');ok=false;}else clearError('pincodeError');
  if(!date){showError('dateError','Please choose a date.');ok=false;}else clearError('dateError');
  if(ok){
    document.querySelectorAll('.form-step').forEach(s=>s.classList.remove('active'));
    const ss=document.getElementById('successState');ss.style.display='block';
    const name=document.getElementById('fullName').value;
    const dev=document.getElementById('deviceName').value;
    document.getElementById('successDetails').innerHTML=`
      <p><strong>Name:</strong> ${name}</p>
      <p><strong>Device:</strong> ${dev}</p>
      <p><strong>City:</strong> ${city}</p>
      <p><strong>Date:</strong> ${date}</p>
    `;
    showToast('Pickup requested successfully! 🌿');
  }
});

// Price estimator
const priceMap={mobile:{working:'₹800–₹3,000',partial:'₹200–₹800',broken:'₹50–₹200'},laptop:{working:'₹3,000–₹12,000',partial:'₹800–₹3,000',broken:'₹200–₹800'},battery:{working:'₹100–₹500',partial:'₹50–₹100',broken:'₹10–₹50'},tv:{working:'₹2,000–₹8,000',partial:'₹500–₹2,000',broken:'₹100–₹500'},fridge:{working:'₹2,000–₹7,000',partial:'₹500–₹2,000',broken:'₹100–₹500'},accessories:{working:'₹100–₹1,000',partial:'₹50–₹300',broken:'₹10–₹50'},other:{working:'₹200–₹2,000',partial:'₹50–₹500',broken:'₹10–₹100'}};
function updatePrice(){
  const cat=document.getElementById('category').value;
  const cond=document.getElementById('condition').value;
  const pv=document.getElementById('priceValue');
  if(cat&&cond&&priceMap[cat]){pv.textContent=priceMap[cat][cond];}else{pv.textContent='— ₹';}
}

// Image upload
document.getElementById('imageUpload').addEventListener('change',function(){
  const file=this.files[0];
  if(file){
    const reader=new FileReader();
    reader.onload=(e)=>{
      const prev=document.getElementById('previewImage');
      prev.src=e.target.result;prev.style.display='block';
      document.getElementById('removeImg').style.display='inline-block';
    };
    reader.readAsDataURL(file);
  }
});
function removeImage(e){
  e.stopPropagation();
  document.getElementById('imageUpload').value='';
  document.getElementById('previewImage').style.display='none';
  document.getElementById('removeImg').style.display='none';
}
document.getElementById('removeImg').addEventListener('click',removeImage);

// Toast
function showToast(msg){
  const t=document.getElementById('toast');
  t.innerHTML='✅ '+msg;t.classList.add('show');
  setTimeout(()=>t.classList.remove('show'),4000);
}

// Set min date for pickup
const dateInput=document.getElementById('pickupDate');
const today=new Date();today.setDate(today.getDate()+1);
dateInput.min=today.toISOString().split('T')[0];
</script>
</body>
</html>