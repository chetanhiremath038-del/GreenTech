<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Collection Centers - GreenTech</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --cream:       #f2faf5;
  --mint:        #d4f0e1;
  --sage:        #a8d5b8;
  --green:       #2e9e5b;
  --green-dark:  #1a6e3c;
  --green-light: rgba(46,158,91,0.1);
  --green-glow:  rgba(46,158,91,0.2);
  --border:      rgba(46,158,91,0.2);
  --border-hi:   rgba(46,158,91,0.38);
  --white:       #ffffff;
  --text:        #0c2718;
  --text-mid:    #2a5039;
  --muted:       rgba(12,39,24,0.5);
}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{background:var(--cream);color:var(--text);font-family:'Jost',sans-serif;overflow-x:hidden;}

body::before{
  content:'';position:fixed;top:-80px;right:-80px;
  width:500px;height:500px;
  background:radial-gradient(circle,rgba(212,240,225,0.55) 0%,transparent 65%);
  border-radius:50%;pointer-events:none;z-index:0;animation:orb1 18s ease-in-out infinite;
}
body::after{
  content:'';position:fixed;bottom:-100px;left:-80px;
  width:450px;height:450px;
  background:radial-gradient(circle,rgba(168,213,184,0.4) 0%,transparent 65%);
  border-radius:50%;pointer-events:none;z-index:0;animation:orb2 22s ease-in-out infinite;
}
@keyframes orb1{0%,100%{transform:translate(0,0)}50%{transform:translate(-30px,20px)}}
@keyframes orb2{0%,100%{transform:translate(0,0)}50%{transform:translate(20px,-30px)}}

/* HEADER */
.header{
  position:fixed;top:0;left:0;width:100%;z-index:1000;
  padding:0 60px;height:74px;
  background:rgba(242,250,245,0.85);backdrop-filter:blur(20px);
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;
}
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

/* HERO BANNER */
.centers-hero{
  position:relative;z-index:1;
  min-height:40vh;display:flex;flex-direction:column;
  justify-content:center;align-items:center;
  text-align:center;padding:120px 40px 60px;
  overflow:hidden;
}
.hero-dots{
  position:absolute;inset:0;
  background-image:radial-gradient(circle,rgba(46,158,91,0.13) 1px,transparent 1px);
  background-size:26px 26px;
  mask-image:radial-gradient(ellipse at center,black 20%,transparent 70%);
  z-index:0;
}
.hero-badge{
  position:relative;z-index:1;
  display:inline-flex;align-items:center;gap:8px;
  background:var(--white);border:1.5px solid var(--border-hi);
  border-radius:50px;padding:6px 18px;
  font-size:11px;color:var(--green-dark);font-weight:700;
  letter-spacing:1.5px;text-transform:uppercase;margin-bottom:20px;
  box-shadow:0 4px 20px rgba(46,158,91,0.1);
  animation:fadeUp 0.6s ease both;
}
.hero-badge::before{content:'';width:7px;height:7px;background:var(--green);border-radius:50%;animation:pulse 2s infinite;}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:0.4;transform:scale(0.7)}}
.centers-hero h1{
  position:relative;z-index:1;
  font-family:'Playfair Display',serif;
  font-size:clamp(34px,5vw,60px);font-weight:900;line-height:1.1;
  margin-bottom:14px;color:var(--text);
  animation:fadeUp 0.7s 0.1s ease both;
}
.centers-hero h1 em{color:var(--green);font-style:italic;}
.centers-hero p{
  position:relative;z-index:1;color:var(--muted);font-size:16px;
  max-width:460px;line-height:1.8;animation:fadeUp 0.7s 0.2s ease both;
}
@keyframes fadeUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)}}

/* SECTION */
.centers-section{
  position:relative;z-index:1;
  padding:20px 60px 80px;max-width:1400px;margin:0 auto;
}

/* SEARCH */
.search-wrap{
  display:flex;align-items:center;gap:12px;
  background:var(--white);border:1.5px solid var(--border);
  border-radius:50px;padding:10px 20px 10px 16px;
  max-width:480px;margin:0 auto 50px;
  box-shadow:0 4px 24px rgba(46,158,91,0.08);
  transition:0.25s;
}
.search-wrap:focus-within{border-color:var(--green);box-shadow:0 0 0 4px var(--green-light),0 4px 24px rgba(46,158,91,0.1);}
.search-wrap svg{color:var(--green);flex-shrink:0;}
.search-box{
  flex:1;border:none;outline:none;background:transparent;
  font-family:'Jost',sans-serif;font-size:15px;color:var(--text);
}
.search-box::placeholder{color:var(--muted);}

/* STATUS FILTER */
.filter-row{display:flex;justify-content:center;gap:10px;margin-bottom:40px;flex-wrap:wrap;}
.filter-pill{
  padding:7px 20px;border-radius:50px;
  border:1.5px solid var(--border);background:var(--white);
  font-family:'Jost',sans-serif;font-size:13px;font-weight:600;
  color:var(--text-mid);cursor:pointer;transition:0.2s;
}
.filter-pill:hover,.filter-pill.active{
  background:var(--green);color:#fff;border-color:var(--green);
  box-shadow:0 4px 14px var(--green-glow);
}

/* GRID */
.center-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
  gap:20px;
}

/* CARD */
.center-card{
  background:var(--white);
  border:1.5px solid var(--border);
  border-radius:22px;padding:28px 24px;
  transition:0.3s cubic-bezier(0.34,1.56,0.64,1);
  position:relative;overflow:hidden;
  display:flex;flex-direction:column;gap:0;
}
.center-card::before{
  content:'';position:absolute;top:0;left:0;right:0;height:3px;
  background:linear-gradient(90deg,transparent,var(--green),transparent);
  transform:scaleX(0);transition:0.4s;
}
.center-card:hover::before{transform:scaleX(1);}
.center-card:hover{
  transform:translateY(-7px);
  box-shadow:0 20px 50px rgba(46,158,91,0.13),0 4px 16px rgba(0,0,0,0.05);
  border-color:var(--border-hi);
}

.card-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:18px;}
.center-card h3{
  font-family:'Playfair Display',serif;
  font-size:17px;font-weight:700;color:var(--text);
  line-height:1.3;flex:1;margin-right:10px;
}

.status{
  display:inline-flex;align-items:center;gap:5px;
  padding:4px 12px;border-radius:50px;font-size:11px;font-weight:700;flex-shrink:0;
}
.status::before{content:'';width:6px;height:6px;border-radius:50%;}
.status.open{background:rgba(46,158,91,0.12);color:var(--green);}
.status.open::before{background:var(--green);animation:pulse 2s infinite;}
.status.closed{background:rgba(220,38,38,0.08);color:#dc2626;}
.status.closed::before{background:#dc2626;}

.center-info{display:flex;flex-direction:column;gap:8px;margin-bottom:20px;}
.info-row{display:flex;align-items:center;gap:8px;font-size:13.5px;color:var(--text-mid);}
.info-row span:first-child{font-size:15px;flex-shrink:0;}

.card-footer{display:flex;gap:10px;margin-top:auto;}
.view-btn{
  flex:1;padding:11px;border-radius:12px;
  border:1.5px solid var(--border);background:var(--cream);
  font-family:'Jost',sans-serif;font-size:13px;font-weight:600;
  color:var(--text-mid);cursor:pointer;transition:0.2s;
}
.view-btn:hover{border-color:var(--green);background:var(--green-light);color:var(--green-dark);}
.dir-btn{
  flex:1;padding:11px;border-radius:12px;
  border:none;background:var(--green);
  font-family:'Jost',sans-serif;font-size:13px;font-weight:600;
  color:#fff;cursor:pointer;transition:0.2s;
  box-shadow:0 4px 14px var(--green-glow);
}
.dir-btn:hover{background:var(--green-dark);transform:translateY(-1px);}

/* Empty state */
.empty-state{
  text-align:center;padding:60px;
  grid-column:1/-1;color:var(--muted);display:none;
}
.empty-state.show{display:block;}
.empty-state p{font-size:16px;margin-top:10px;}

/* Footer */
.footer{
  background:var(--white);border-top:1px solid var(--border);
  padding:34px 60px;display:flex;align-items:center;
  justify-content:space-between;flex-wrap:wrap;gap:18px;
  position:relative;z-index:1;
}
.footer-title{font-family:'Playfair Display',serif;font-weight:700;color:var(--green-dark);font-size:18px;}
.footer-text{color:var(--muted);font-size:13px;margin-left:12px;}
.footer-links{display:flex;gap:22px;}
.footer-links a{color:var(--muted);text-decoration:none;font-size:13px;transition:0.2s;}
.footer-links a:hover{color:var(--green-dark);}

@media(max-width:768px){
  .header{padding:0 24px;}
  .hamburger{display:flex;}
  .navbar{display:none;}
  .centers-section{padding:20px 20px 60px;}
  .footer{padding:28px 22px;flex-direction:column;align-items:flex-start;}
}
</style>
</head>
<body>

<header class="header" id="header">
  <div class="nav-container">
    <a href="Home.php" class="logo-section">
      <svg width="32" height="32" viewBox="0 0 36 36" fill="none">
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
    <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
  </div>
</header>

<section class="centers-hero">
  <div class="hero-dots"></div>
  <div class="hero-badge">📍 Find a Center Near You</div>
  <h1>Nearby Collection<br><em>Centers</em></h1>
  <p>Locate certified e-waste drop-off points across India and schedule your pickup today.</p>
</section>

<section class="centers-section">
  <div class="search-wrap">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
    <input type="text" id="searchBox" placeholder="Search by city or center name..." class="search-box">
  </div>

  <div class="filter-row">
    <button class="filter-pill active" data-filter="all">All Centers</button>
    <button class="filter-pill" data-filter="open">Open Now</button>
    <button class="filter-pill" data-filter="closed">Closed</button>
  </div>

  <div class="center-grid" id="centerGrid">

    <div class="center-card" data-status="open" data-city="dharwad">
      <div class="card-header">
        <h3>GreenTech Hub — Dharwad</h3>
        <span class="status open">Open</span>
      </div>
      <div class="center-info">
        <div class="info-row"><span>📍</span><span>Dharwad, Karnataka</span></div>
        <div class="info-row"><span>📌</span><span>Near Bus Stand</span></div>
        <div class="info-row"><span>📞</span><span>9876543210</span></div>
        <div class="info-row"><span>🕒</span><span>9 AM – 6 PM</span></div>
      </div>
      <div class="card-footer">
        <button class="view-btn">View Details</button>
        <button class="dir-btn">Directions →</button>
      </div>
    </div>

    <div class="center-card" data-status="open" data-city="hubli">
      <div class="card-header">
        <h3>E-Waste Center — Hubli</h3>
        <span class="status open">Open</span>
      </div>
      <div class="center-info">
        <div class="info-row"><span>📍</span><span>Hubli, Karnataka</span></div>
        <div class="info-row"><span>📌</span><span>Vidyanagar</span></div>
        <div class="info-row"><span>📞</span><span>9123456780</span></div>
        <div class="info-row"><span>🕒</span><span>10 AM – 7 PM</span></div>
      </div>
      <div class="card-footer">
        <button class="view-btn">View Details</button>
        <button class="dir-btn">Directions →</button>
      </div>
    </div>

    <div class="center-card" data-status="closed" data-city="belgaum">
      <div class="card-header">
        <h3>Recycle Zone — Belgaum</h3>
        <span class="status closed">Closed</span>
      </div>
      <div class="center-info">
        <div class="info-row"><span>📍</span><span>Belgaum, Karnataka</span></div>
        <div class="info-row"><span>📌</span><span>Market Area</span></div>
        <div class="info-row"><span>📞</span><span>9988776655</span></div>
        <div class="info-row"><span>🕒</span><span>9 AM – 5 PM</span></div>
      </div>
      <div class="card-footer">
        <button class="view-btn">View Details</button>
        <button class="dir-btn" style="background:var(--muted);box-shadow:none;cursor:default;">Closed Today</button>
      </div>
    </div>

    <div class="center-card" data-status="open" data-city="bangalore">
      <div class="card-header">
        <h3>GreenTech Hub — Bangalore</h3>
        <span class="status open">Open</span>
      </div>
      <div class="center-info">
        <div class="info-row"><span>📍</span><span>Bangalore, Karnataka</span></div>
        <div class="info-row"><span>📌</span><span>Electronic City</span></div>
        <div class="info-row"><span>📞</span><span>9012345678</span></div>
        <div class="info-row"><span>🕒</span><span>9 AM – 6 PM</span></div>
      </div>
      <div class="card-footer">
        <button class="view-btn">View Details</button>
        <button class="dir-btn">Directions →</button>
      </div>
    </div>

    <div class="center-card" data-status="open" data-city="mysore">
      <div class="card-header">
        <h3>E-Waste Center — Mysore</h3>
        <span class="status open">Open</span>
      </div>
      <div class="center-info">
        <div class="info-row"><span>📍</span><span>Mysore, Karnataka</span></div>
        <div class="info-row"><span>📌</span><span>Kuvempunagar</span></div>
        <div class="info-row"><span>📞</span><span>9123456781</span></div>
        <div class="info-row"><span>🕒</span><span>10 AM – 7 PM</span></div>
      </div>
      <div class="card-footer">
        <button class="view-btn">View Details</button>
        <button class="dir-btn">Directions →</button>
      </div>
    </div>

    <div class="center-card" data-status="open" data-city="pune">
      <div class="card-header">
        <h3>Recycle Zone — Pune</h3>
        <span class="status open">Open</span>
      </div>
      <div class="center-info">
        <div class="info-row"><span>📍</span><span>Pune, Maharashtra</span></div>
        <div class="info-row"><span>📌</span><span>Shivajinagar</span></div>
        <div class="info-row"><span>📞</span><span>9988776656</span></div>
        <div class="info-row"><span>🕒</span><span>9 AM – 5 PM</span></div>
      </div>
      <div class="card-footer">
        <button class="view-btn">View Details</button>
        <button class="dir-btn">Directions →</button>
      </div>
    </div>

    <div class="center-card" data-status="open" data-city="mumbai">
      <div class="card-header">
        <h3>GreenTech Hub — Mumbai</h3>
        <span class="status open">Open</span>
      </div>
      <div class="center-info">
        <div class="info-row"><span>📍</span><span>Mumbai, Maharashtra</span></div>
        <div class="info-row"><span>📌</span><span>Andheri East</span></div>
        <div class="info-row"><span>📞</span><span>9876501234</span></div>
        <div class="info-row"><span>🕒</span><span>9 AM – 6 PM</span></div>
      </div>
      <div class="card-footer">
        <button class="view-btn">View Details</button>
        <button class="dir-btn">Directions →</button>
      </div>
    </div>

    <div class="center-card" data-status="closed" data-city="hyderabad">
      <div class="card-header">
        <h3>E-Waste Center — Hyderabad</h3>
        <span class="status closed">Closed</span>
      </div>
      <div class="center-info">
        <div class="info-row"><span>📍</span><span>Hyderabad, Telangana</span></div>
        <div class="info-row"><span>📌</span><span>Hi-Tech City</span></div>
        <div class="info-row"><span>📞</span><span>9123409876</span></div>
        <div class="info-row"><span>🕒</span><span>10 AM – 7 PM</span></div>
      </div>
      <div class="card-footer">
        <button class="view-btn">View Details</button>
        <button class="dir-btn" style="background:var(--muted);box-shadow:none;cursor:default;">Closed Today</button>
      </div>
    </div>

    <div class="center-card" data-status="closed" data-city="goa">
      <div class="card-header">
        <h3>Recycle Zone — Goa</h3>
        <span class="status closed">Closed</span>
      </div>
      <div class="center-info">
        <div class="info-row"><span>📍</span><span>Panaji, Goa</span></div>
        <div class="info-row"><span>📌</span><span>Panaji Main Road</span></div>
        <div class="info-row"><span>📞</span><span>9988701234</span></div>
        <div class="info-row"><span>🕒</span><span>9 AM – 5 PM</span></div>
      </div>
      <div class="card-footer">
        <button class="view-btn">View Details</button>
        <button class="dir-btn" style="background:var(--muted);box-shadow:none;cursor:default;">Closed Today</button>
      </div>
    </div>

    <div class="empty-state" id="emptyState">
      <div style="font-size:48px">🌿</div>
      <p>No centers found for your search.</p>
    </div>
  </div>
</section>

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
const searchBox=document.getElementById('searchBox');
const cards=document.querySelectorAll('.center-card');
const emptyState=document.getElementById('emptyState');
const filterPills=document.querySelectorAll('.filter-pill');
let currentFilter='all';

function filterCards(){
  const q=searchBox.value.toLowerCase();
  let visible=0;
  cards.forEach(card=>{
    if(card.classList.contains('empty-state'))return;
    const text=card.innerText.toLowerCase();
    const status=card.dataset.status;
    const matchSearch=text.includes(q);
    const matchFilter=currentFilter==='all'||status===currentFilter;
    if(matchSearch&&matchFilter){card.style.display='';visible++;}
    else{card.style.display='none';}
  });
  emptyState.classList.toggle('show',visible===0);
}

searchBox.addEventListener('keyup',filterCards);
filterPills.forEach(pill=>{
  pill.addEventListener('click',()=>{
    filterPills.forEach(p=>p.classList.remove('active'));
    pill.classList.add('active');
    currentFilter=pill.dataset.filter;
    filterCards();
  });
});
</script>
</body>
</html>