<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buy Products - GreenTech</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{
  --cream:#f2faf5;--mint:#d4f0e1;--sage:#a8d5b8;
  --green:#2e9e5b;--green-dark:#1a6e3c;--green-mid:#3db870;
  --green-light:rgba(46,158,91,0.1);--green-glow:rgba(46,158,91,0.2);
  --border:rgba(46,158,91,0.2);--border-hi:rgba(46,158,91,0.38);
  --white:#ffffff;--text:#0c2718;--text-mid:#2a5039;--muted:rgba(12,39,24,0.5);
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

/* Cart icon in header */
.cart-icon-btn{
  position:relative;background:var(--white);border:1.5px solid var(--border);
  border-radius:50%;width:42px;height:42px;display:flex;align-items:center;justify-content:center;
  cursor:pointer;transition:0.2s;margin-left:10px;
}
.cart-icon-btn:hover{border-color:var(--green);background:var(--green-light);}
.cart-count{
  position:absolute;top:-5px;right:-5px;
  background:var(--green);color:#fff;
  border-radius:50%;width:19px;height:19px;
  font-size:11px;font-weight:700;
  display:flex;align-items:center;justify-content:center;
  opacity:0;transform:scale(0);transition:0.25s cubic-bezier(0.34,1.56,0.64,1);
}
.cart-count.show{opacity:1;transform:scale(1);}

.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:8px;background:none;border:none;}
.hamburger span{display:block;width:24px;height:2px;background:var(--green-dark);border-radius:2px;}

/* HERO */
.hero-section{position:relative;z-index:1;padding:130px 60px 70px;background:linear-gradient(160deg,var(--cream) 0%,var(--mint) 60%,rgba(168,213,184,0.4) 100%);overflow:hidden;}
.hero-section::before{content:'';position:absolute;inset:0;background-image:radial-gradient(circle,rgba(46,158,91,0.1) 1px,transparent 1px);background-size:24px 24px;mask-image:radial-gradient(ellipse at 30% 50%,black 20%,transparent 70%);}
.hero-content{position:relative;z-index:1;max-width:560px;}
.hero-label{display:inline-flex;align-items:center;gap:8px;background:var(--white);border:1.5px solid var(--border-hi);border-radius:50px;padding:6px 18px;font-size:11px;color:var(--green-dark);font-weight:700;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:22px;box-shadow:0 4px 20px rgba(46,158,91,0.1);animation:fadeUp 0.6s ease both;}
.hero-label::before{content:'';width:7px;height:7px;background:var(--green);border-radius:50%;animation:pulse 2s infinite;}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:0.4;transform:scale(0.7)}}
@keyframes fadeUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)}}
.hero-title{font-family:'Playfair Display',serif;font-size:clamp(36px,5vw,60px);font-weight:900;line-height:1.08;margin-bottom:16px;color:var(--text);animation:fadeUp 0.7s 0.1s ease both;}
.hero-title em{color:var(--green);font-style:italic;}
.hero-subtitle{color:var(--muted);font-size:16px;line-height:1.75;max-width:440px;margin-bottom:32px;animation:fadeUp 0.7s 0.2s ease both;}
.stats-row{display:flex;gap:28px;flex-wrap:wrap;animation:fadeUp 0.7s 0.3s ease both;}
.stat-item{display:flex;flex-direction:column;}
.stat-number{font-family:'Playfair Display',serif;font-size:26px;font-weight:900;color:var(--green);}
.stat-label{font-size:12px;color:var(--muted);}

/* BUY SECTION */
.buy-section{position:relative;z-index:1;padding:50px 60px 80px;max-width:1400px;margin:0 auto;}

/* FILTER BAR */
.filter-bar{display:flex;gap:14px;align-items:center;flex-wrap:wrap;margin-bottom:24px;background:var(--white);border:1.5px solid var(--border);border-radius:18px;padding:14px 18px;box-shadow:0 4px 24px rgba(46,158,91,0.07);}
.search-wrapper{display:flex;align-items:center;gap:8px;flex:1;min-width:200px;background:var(--cream);border:1.5px solid var(--border);border-radius:12px;padding:9px 14px;transition:0.2s;}
.search-wrapper:focus-within{border-color:var(--green);box-shadow:0 0 0 3px var(--green-light);}
.search-icon{color:var(--green);flex-shrink:0;width:16px;height:16px;}
.search-box{border:none;outline:none;background:transparent;font-family:'Jost',sans-serif;font-size:14px;color:var(--text);width:100%;}
.search-box::placeholder{color:var(--muted);}
.filters{display:flex;gap:10px;flex-wrap:wrap;}
.filter-select{padding:9px 14px;border-radius:12px;border:1.5px solid var(--border);background:var(--cream);font-family:'Jost',sans-serif;font-size:13px;color:var(--text-mid);cursor:pointer;outline:none;transition:0.2s;}
.filter-select:focus{border-color:var(--green);}

.results-info{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px;}
#resultCount{font-size:14px;color:var(--muted);font-weight:500;}

/* PRODUCT GRID */
.product-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px;}

/* PRODUCT CARD */
.product-card{background:var(--white);border:1.5px solid var(--border);border-radius:22px;overflow:hidden;transition:0.3s cubic-bezier(0.34,1.56,0.64,1);position:relative;display:flex;flex-direction:column;}
.product-card:hover{transform:translateY(-7px);box-shadow:0 20px 50px rgba(46,158,91,0.13),0 4px 16px rgba(0,0,0,0.05);border-color:var(--border-hi);}
.card-badge{position:absolute;top:14px;left:14px;z-index:2;padding:4px 12px;border-radius:50px;background:var(--green);color:#fff;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;}
.img-box{position:relative;overflow:hidden;height:200px;background:var(--mint);}
.img-box img{width:100%;height:100%;object-fit:cover;transition:transform 0.4s;}
.product-card:hover .img-box img{transform:scale(1.06);}
.img-overlay{position:absolute;inset:0;background:rgba(12,39,24,0.4);display:flex;align-items:center;justify-content:center;opacity:0;transition:0.25s;}
.product-card:hover .img-overlay{opacity:1;}
.quick-view{padding:10px 22px;border-radius:50px;background:rgba(255,255,255,0.95);border:none;font-family:'Jost',sans-serif;font-size:13px;font-weight:600;color:var(--green-dark);cursor:pointer;transition:0.2s;}
.quick-view:hover{background:#fff;transform:scale(1.05);}
.card-content{padding:18px 18px 20px;flex:1;display:flex;flex-direction:column;gap:10px;}
.card-content h3{font-family:'Playfair Display',serif;font-size:16px;font-weight:700;color:var(--text);}
.badge-row{display:flex;align-items:center;gap:8px;}
.badge{padding:3px 12px;border-radius:50px;font-size:11px;font-weight:700;}
.badge.good{background:rgba(46,158,91,0.12);color:var(--green);}
.verified{font-size:11px;color:var(--green);font-weight:600;}
.info-row{display:flex;justify-content:space-between;align-items:center;}
.location{font-size:12.5px;color:var(--muted);}
.price{font-family:'Playfair Display',serif;font-size:20px;font-weight:900;color:var(--green-dark);}
.buy-btn{margin-top:auto;padding:12px;border-radius:14px;border:none;background:linear-gradient(135deg,var(--green),var(--green-dark));color:#fff;font-family:'Jost',sans-serif;font-size:14px;font-weight:600;cursor:pointer;transition:0.2s;box-shadow:0 4px 14px var(--green-glow);}
.buy-btn:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(46,158,91,0.3);}
.buy-btn.added{background:linear-gradient(135deg,#1a6e3c,#0d4a28);}

/* LOAD MORE */
.load-more-container{text-align:center;margin-top:42px;}
.load-more-btn{padding:14px 44px;border-radius:50px;border:2px solid var(--green);background:transparent;font-family:'Jost',sans-serif;font-size:15px;font-weight:600;color:var(--green);cursor:pointer;transition:0.25s;}
.load-more-btn:hover{background:var(--green);color:#fff;box-shadow:0 8px 24px var(--green-glow);}

/* ===================== CART DRAWER ===================== */
.cart-backdrop{
  position:fixed;inset:0;z-index:2000;
  background:rgba(12,39,24,0.45);backdrop-filter:blur(6px);
  opacity:0;visibility:hidden;transition:0.35s;
}
.cart-backdrop.open{opacity:1;visibility:visible;}

.cart-drawer{
  position:fixed;top:0;right:0;z-index:2001;
  width:min(520px,100vw);height:100vh;
  background:var(--white);
  border-left:1.5px solid var(--border);
  box-shadow:-30px 0 80px rgba(12,39,24,0.12);
  display:flex;flex-direction:column;
  transform:translateX(100%);
  transition:0.4s cubic-bezier(0.34,1.2,0.64,1);
  overflow:hidden;
}
.cart-drawer.open{transform:translateX(0);}

/* Drawer top bar */
.drawer-header{
  padding:22px 26px 18px;
  border-bottom:1.5px solid var(--border);
  display:flex;align-items:center;justify-content:space-between;
  background:linear-gradient(135deg,var(--cream),var(--mint));
  flex-shrink:0;
}
.drawer-title{
  font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:var(--text);
  display:flex;align-items:center;gap:10px;
}
.drawer-title-count{
  background:var(--green);color:#fff;
  border-radius:50px;padding:2px 10px;font-size:13px;
  font-family:'Jost',sans-serif;font-weight:700;
}
.drawer-close{
  background:var(--white);border:1.5px solid var(--border);
  border-radius:50%;width:36px;height:36px;font-size:18px;
  cursor:pointer;transition:0.2s;color:var(--text-mid);
  display:flex;align-items:center;justify-content:center;
}
.drawer-close:hover{background:var(--mint);color:var(--green-dark);border-color:var(--green);}

/* Empty state */
.cart-empty{
  flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;
  gap:14px;padding:40px;text-align:center;
}
.cart-empty svg{opacity:0.25;}
.cart-empty p{font-size:16px;color:var(--muted);}
.cart-empty small{font-size:13px;color:var(--muted);opacity:0.7;}

/* Cart items list */
.cart-items-list{
  flex:1;overflow-y:auto;padding:0;
  scrollbar-width:thin;scrollbar-color:var(--sage) transparent;
}
.cart-items-list::-webkit-scrollbar{width:5px;}
.cart-items-list::-webkit-scrollbar-thumb{background:var(--sage);border-radius:10px;}

/* Individual cart item */
.cart-item{
  display:flex;gap:0;
  border-bottom:1.5px solid var(--border);
  animation:slideInRight 0.35s cubic-bezier(0.34,1.2,0.64,1) both;
  background:var(--white);
  transition:background 0.2s;
}
.cart-item:hover{background:var(--cream);}
@keyframes slideInRight{from{opacity:0;transform:translateX(30px)}to{opacity:1;transform:translateX(0)}}

/* Product image panel */
.ci-image{
  width:120px;height:140px;flex-shrink:0;
  background:var(--mint);overflow:hidden;
  position:relative;
}
.ci-image img{width:100%;height:100%;object-fit:cover;}
.ci-image-placeholder{
  width:100%;height:100%;display:flex;align-items:center;justify-content:center;
  background:linear-gradient(135deg,var(--mint),var(--sage));
}

/* Product details panel */
.ci-details{
  flex:1;padding:16px 16px 14px;display:flex;flex-direction:column;gap:8px;
}
.ci-name{font-family:'Playfair Display',serif;font-size:16px;font-weight:700;color:var(--text);line-height:1.2;}
.ci-meta-row{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.ci-badge{padding:2px 10px;border-radius:50px;font-size:10px;font-weight:700;background:rgba(46,158,91,0.12);color:var(--green);}
.ci-verified{font-size:10px;color:var(--green);font-weight:600;}
.ci-location{font-size:12px;color:var(--muted);display:flex;align-items:center;gap:4px;}
.ci-price{font-family:'Playfair Display',serif;font-size:22px;font-weight:900;color:var(--green-dark);}

/* Features list inside cart item */
.ci-features{display:flex;flex-direction:column;gap:4px;margin-top:2px;}
.ci-feature{font-size:11.5px;color:var(--text-mid);display:flex;align-items:center;gap:5px;}
.ci-feature::before{content:'✓';color:var(--green);font-weight:700;font-size:11px;}

/* Qty + remove row */
.ci-actions{display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:8px;}
.ci-qty{display:flex;align-items:center;gap:8px;}
.qty-btn{
  width:26px;height:26px;border-radius:8px;
  border:1.5px solid var(--border);background:var(--cream);
  font-size:14px;font-weight:700;color:var(--green-dark);
  cursor:pointer;transition:0.15s;display:flex;align-items:center;justify-content:center;
}
.qty-btn:hover{background:var(--green);color:#fff;border-color:var(--green);}
.qty-val{font-size:15px;font-weight:700;color:var(--text);min-width:20px;text-align:center;}
.ci-remove{
  font-size:11px;color:var(--muted);font-weight:600;
  background:none;border:none;cursor:pointer;padding:4px 8px;
  border-radius:8px;transition:0.2s;
}
.ci-remove:hover{color:#dc2626;background:rgba(220,38,38,0.06);}

/* Drawer footer */
.drawer-footer{
  flex-shrink:0;border-top:1.5px solid var(--border);
  padding:20px 26px 26px;
  background:linear-gradient(to top,var(--cream),var(--white));
}
.subtotal-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;}
.subtotal-label{font-size:13px;color:var(--muted);font-weight:500;}
.subtotal-val{font-family:'Playfair Display',serif;font-size:24px;font-weight:900;color:var(--green-dark);}
.savings-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;}
.savings-label{font-size:12px;color:var(--green);font-weight:600;}
.savings-val{font-size:12px;color:var(--green);font-weight:700;}
.checkout-btn{
  width:100%;padding:15px;border-radius:16px;border:none;
  background:linear-gradient(135deg,var(--green),var(--green-dark));
  color:#fff;font-family:'Jost',sans-serif;font-size:15px;font-weight:700;
  cursor:pointer;transition:0.25s;
  box-shadow:0 6px 20px var(--green-glow);
  letter-spacing:0.3px;
}
.checkout-btn:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(46,158,91,0.35);}
.clear-cart-btn{
  width:100%;margin-top:10px;padding:10px;border-radius:12px;
  border:1.5px solid var(--border);background:transparent;
  color:var(--muted);font-family:'Jost',sans-serif;font-size:13px;font-weight:500;
  cursor:pointer;transition:0.2s;
}
.clear-cart-btn:hover{border-color:#dc2626;color:#dc2626;background:rgba(220,38,38,0.04);}

/* MODAL */
.modal{position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;opacity:0;visibility:hidden;transition:0.3s;}
.modal.active{opacity:1;visibility:visible;}
.modal-overlay{position:absolute;inset:0;background:rgba(12,39,24,0.5);backdrop-filter:blur(8px);}
.modal-content{position:relative;z-index:1;background:var(--white);border:1.5px solid var(--border);border-radius:28px;max-width:720px;width:90%;overflow:hidden;transform:scale(0.92) translateY(20px);transition:0.35s cubic-bezier(0.34,1.56,0.64,1);max-height:90vh;overflow-y:auto;}
.modal.active .modal-content{transform:scale(1) translateY(0);}
.modal-close{position:absolute;top:16px;right:18px;z-index:2;background:var(--cream);border:1.5px solid var(--border);border-radius:50%;width:36px;height:36px;font-size:18px;cursor:pointer;transition:0.2s;color:var(--text-mid);}
.modal-close:hover{background:var(--mint);color:var(--green-dark);}
.modal-body{display:grid;grid-template-columns:1fr 1fr;}
.modal-image{height:340px;background:var(--mint);}
.modal-image img{width:100%;height:100%;object-fit:cover;}
.modal-info{padding:30px 26px;display:flex;flex-direction:column;gap:14px;}
.modal-info h2{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:var(--text);}
.modal-meta{display:flex;align-items:center;gap:10px;}
.modal-price{font-family:'Playfair Display',serif;font-size:28px;font-weight:900;color:var(--green-dark);}
.modal-location{display:flex;align-items:center;gap:6px;font-size:13px;color:var(--muted);}
.modal-features h3{font-size:13px;font-weight:700;color:var(--text);margin-bottom:10px;text-transform:uppercase;letter-spacing:0.05em;}
.modal-features ul{list-style:none;display:flex;flex-direction:column;gap:6px;}
.modal-features ul li{font-size:13px;color:var(--text-mid);}
.modal-actions{display:flex;gap:10px;margin-top:auto;}
.contact-seller-btn{flex:1;padding:11px;border-radius:12px;border:1.5px solid var(--border);background:var(--cream);font-family:'Jost',sans-serif;font-size:13px;font-weight:600;color:var(--text-mid);cursor:pointer;transition:0.2s;}
.contact-seller-btn:hover{border-color:var(--green);background:var(--green-light);color:var(--green-dark);}
.add-cart-btn{flex:1;padding:11px;border-radius:12px;border:none;background:var(--green);font-family:'Jost',sans-serif;font-size:13px;font-weight:600;color:#fff;cursor:pointer;transition:0.2s;box-shadow:0 4px 14px var(--green-glow);}
.add-cart-btn:hover{background:var(--green-dark);}

/* FOOTER */
.footer{background:var(--white);border-top:1px solid var(--border);padding:34px 60px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:18px;position:relative;z-index:1;}
.footer-title{font-family:'Playfair Display',serif;font-weight:700;color:var(--green-dark);font-size:18px;}
.footer-text{color:var(--muted);font-size:13px;margin-left:12px;}
.footer-links{display:flex;gap:22px;}
.footer-links a{color:var(--muted);text-decoration:none;font-size:13px;transition:0.2s;}
.footer-links a:hover{color:var(--green-dark);}

@media(max-width:768px){
  .header,.buy-section,.footer{padding-left:22px;padding-right:22px;}
  .hamburger{display:flex;}
  .navbar{display:none;}
  .hero-section{padding:120px 22px 60px;}
  .modal-body{grid-template-columns:1fr;}
  .cart-drawer{width:100vw;}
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
    <!-- Cart button -->
    <button class="cart-icon-btn" onclick="openCart()" title="View Cart">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2e9e5b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
      </svg>
      <span class="cart-count" id="cartCount">0</span>
    </button>
    <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
  </div>
</header>

<section class="hero-section">
  <div class="hero-content">
    <div class="hero-label">Refurbished Marketplace</div>
    <h1 class="hero-title">Quality Tech at<br><em>Sustainable Prices</em></h1>
    <p class="hero-subtitle">Discover certified refurbished electronics — great for your wallet and the planet.</p>
    <div class="stats-row">
      <div class="stat-item"><span class="stat-number">500+</span><span class="stat-label">Products</span></div>
      <div class="stat-item"><span class="stat-number">95%</span><span class="stat-label">Satisfaction</span></div>
      <div class="stat-item"><span class="stat-number">24/7</span><span class="stat-label">Support</span></div>
    </div>
  </div>
</section>

<section class="buy-section">
  <div class="filter-bar">
    <div class="search-wrapper">
      <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
      <input type="text" id="searchInput" placeholder="Search products, cities..." class="search-box">
    </div>
    <div class="filters">
      <select id="categoryFilter" class="filter-select">
        <option value="all">All Categories</option>
        <option value="mobile">Mobile</option>
        <option value="laptop">Laptop</option>
        <option value="earbuds">Earbuds</option>
      </select>
      <select id="conditionFilter" class="filter-select">
        <option value="all">All Conditions</option>
        <option value="good">Good</option>
        <option value="avg">Average</option>
        <option value="bad">Fair</option>
      </select>
      <select id="sortFilter" class="filter-select">
        <option value="default">Sort By</option>
        <option value="price-low">Price: Low → High</option>
        <option value="price-high">Price: High → Low</option>
        <option value="name">Name: A–Z</option>
      </select>
    </div>
  </div>

  <div class="results-info">
    <span id="resultCount">9 products found</span>
  </div>

  <div class="product-grid" id="productGrid">

    <div class="product-card" data-category="earbuds" data-condition="good" data-price="800" data-name="Boat Earbuds" data-location="Dharwad" data-img="">
      <div class="card-badge">Trending</div>
      <div class="img-box">
        <img src="boAt Airdopes 141 ANC TWS Earbuds with 32 dB ANC….jfif" alt="Boat Earbuds" onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#d4f0e1,#a8d5b8)'">
        <div class="img-overlay"><button class="quick-view" onclick="openModal('Boat Earbuds','₹800','Good','Dharwad','')">Quick View</button></div>
      </div>
      <div class="card-content">
        <h3>Boat Earbuds</h3>
        <div class="badge-row"><span class="badge good">Good</span><span class="verified">✓ Verified</span></div>
        <div class="info-row"><span class="location">📍 Dharwad</span><span class="price">₹800</span></div>
        <button class="buy-btn" onclick="addToCart(this,'Boat Earbuds','₹800',800,'Good','Dharwad','earbuds')">Add to Cart</button>
      </div>
    </div>

    <div class="product-card" data-category="laptop" data-condition="good" data-price="6000" data-name="HP Laptop">
      <div class="card-badge featured" style="background:var(--green-dark)">Featured</div>
      <div class="img-box">
        <img src="I want to buy this hp pavilion laptop 💻.jfif" alt="HP Laptop" onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#d4f0e1,#a8d5b8)'">
        <div class="img-overlay"><button class="quick-view" onclick="openModal('HP Laptop','₹6000','Good','Hubli','')">Quick View</button></div>
      </div>
      <div class="card-content">
        <h3>HP Laptop</h3>
        <div class="badge-row"><span class="badge good">Good</span><span class="verified">✓ Verified</span></div>
        <div class="info-row"><span class="location">📍 Hubli</span><span class="price">₹6,000</span></div>
        <button class="buy-btn" onclick="addToCart(this,'HP Laptop','₹6,000',6000,'Good','Hubli','laptop')">Add to Cart</button>
      </div>
    </div>

    <div class="product-card" data-category="mobile" data-condition="good" data-price="1500" data-name="Redmi Phone">
      <div class="img-box">
        <img src="redmie.jfif." alt="Redmi Phone" onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#d4f0e1,#a8d5b8)'">
        <div class="img-overlay"><button class="quick-view" onclick="openModal('Redmi Phone','₹1500','Good','Belgaum','')">Quick View</button></div>
      </div>
      <div class="card-content">
        <h3>Redmi Phone</h3>
        <div class="badge-row"><span class="badge good">Good</span><span class="verified">✓ Verified</span></div>
        <div class="info-row"><span class="location">📍 Belgaum</span><span class="price">₹1,500</span></div>
        <button class="buy-btn" onclick="addToCart(this,'Redmi Phone','₹1,500',1500,'Good','Belgaum','mobile')">Add to Cart</button>
      </div>
    </div>

    <div class="product-card" data-category="mobile" data-condition="good" data-price="1200" data-name="Samsung Phone">
      <div class="img-box">
        <img src="Samsung Galaxy S25+.jfif" alt="Samsung Phone" onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#d4f0e1,#a8d5b8)'">
        <div class="img-overlay"><button class="quick-view" onclick="openModal('Samsung Phone','₹1200','Good','Dharwad','')">Quick View</button></div>
      </div>
      <div class="card-content">
        <h3>Samsung Phone</h3>
        <div class="badge-row"><span class="badge good">Good</span><span class="verified">✓ Verified</span></div>
        <div class="info-row"><span class="location">📍 Dharwad</span><span class="price">₹1,200</span></div>
        <button class="buy-btn" onclick="addToCart(this,'Samsung Phone','₹1,200',1200,'Good','Dharwad','mobile')">Add to Cart</button>
      </div>
    </div>

    <div class="product-card" data-category="mobile" data-condition="good" data-price="2000" data-name="iPhone 8">
      <div class="img-box">
        <img src="Apple.jfif" alt="iPhone 8" onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#d4f0e1,#a8d5b8)'">
        <div class="img-overlay"><button class="quick-view" onclick="openModal('iPhone 8','₹2000','Good','Hubli','')">Quick View</button></div>
      </div>
      <div class="card-content">
        <h3>iPhone 8</h3>
        <div class="badge-row"><span class="badge good">Good</span><span class="verified">✓ Verified</span></div>
        <div class="info-row"><span class="location">📍 Hubli</span><span class="price">₹2,000</span></div>
        <button class="buy-btn" onclick="addToCart(this,'iPhone 8','₹2,000',2000,'Good','Hubli','mobile')">Add to Cart</button>
      </div>
    </div>

    <div class="product-card" data-category="laptop" data-condition="good" data-price="5000" data-name="Dell Laptop">
      <div class="img-box">
        <img src="dell.jfif" alt="Dell Laptop" onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#d4f0e1,#a8d5b8)'">
        <div class="img-overlay"><button class="quick-view" onclick="openModal('Dell Laptop','₹5000','Good','Belgaum','')">Quick View</button></div>
      </div>
      <div class="card-content">
        <h3>Dell Laptop</h3>
        <div class="badge-row"><span class="badge good">Good</span><span class="verified">✓ Verified</span></div>
        <div class="info-row"><span class="location">📍 Belgaum</span><span class="price">₹5,000</span></div>
        <button class="buy-btn" onclick="addToCart(this,'Dell Laptop','₹5,000',5000,'Good','Belgaum','laptop')">Add to Cart</button>
      </div>
    </div>

    <div class="product-card" data-category="earbuds" data-condition="good" data-price="900" data-name="JBL Earbuds">
      <div class="img-box">
        <img src="JBL Tune Flex .jfif" alt="JBL Earbuds" onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#d4f0e1,#a8d5b8)'">
        <div class="img-overlay"><button class="quick-view" onclick="openModal('JBL Earbuds','₹900','Good','Bangalore','')">Quick View</button></div>
      </div>
      <div class="card-content">
        <h3>JBL Earbuds</h3>
        <div class="badge-row"><span class="badge good">Good</span><span class="verified">✓ Verified</span></div>
        <div class="info-row"><span class="location">📍 Bangalore</span><span class="price">₹900</span></div>
        <button class="buy-btn" onclick="addToCart(this,'JBL Earbuds','₹900',900,'Good','Bangalore','earbuds')">Add to Cart</button>
      </div>
    </div>

    <div class="product-card" data-category="laptop" data-condition="good" data-price="4500" data-name="Lenovo Laptop">
      <div class="img-box">
        <img src="Lenovo Laptop.jfif" alt="Lenovo Laptop" onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#d4f0e1,#a8d5b8)'">
        <div class="img-overlay"><button class="quick-view" onclick="openModal('Lenovo Laptop','₹4500','Good','Mysore','')">Quick View</button></div>
      </div>
      <div class="card-content">
        <h3>Lenovo Laptop</h3>
        <div class="badge-row"><span class="badge good">Good</span><span class="verified">✓ Verified</span></div>
        <div class="info-row"><span class="location">📍 Mysore</span><span class="price">₹4,500</span></div>
        <button class="buy-btn" onclick="addToCart(this,'Lenovo Laptop','₹4,500',4500,'Good','Mysore','laptop')">Add to Cart</button>
      </div>
    </div>

    <div class="product-card" data-category="mobile" data-condition="good" data-price="1800" data-name="OnePlus Phone">
      <div class="card-badge" style="background:#e67e22;">Hot Deal</div>
      <div class="img-box">
        <img src="OnePlus.jfif" alt="OnePlus Phone" onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#d4f0e1,#a8d5b8)'">
        <div class="img-overlay"><button class="quick-view" onclick="openModal('OnePlus Phone','₹1800','Good','Pune','')">Quick View</button></div>
      </div>
      <div class="card-content">
        <h3>OnePlus Phone</h3>
        <div class="badge-row"><span class="badge good">Good</span><span class="verified">✓ Verified</span></div>
        <div class="info-row"><span class="location">📍 Pune</span><span class="price">₹1,800</span></div>
        <button class="buy-btn" onclick="addToCart(this,'OnePlus Phone','₹1,800',1800,'Good','Pune','mobile')">Add to Cart</button>
      </div>
    </div>

  </div>

  <div class="load-more-container">
    <button class="load-more-btn" id="loadMoreBtn">Load More Products</button>
  </div>
</section>

<!-- MODAL -->
<div class="modal" id="productModal">
  <div class="modal-overlay" onclick="closeModal()"></div>
  <div class="modal-content">
    <button class="modal-close" onclick="closeModal()">×</button>
    <div class="modal-body">
      <div class="modal-image"><img id="modalImage" src="" alt="" style="display:none"></div>
      <div class="modal-info">
        <h2 id="modalTitle"></h2>
        <div class="modal-meta"><span class="badge good" id="modalCondition"></span><span class="verified">✓ Verified Seller</span></div>
        <div class="modal-price" id="modalPrice"></div>
        <div class="modal-location">📍 <span id="modalLocation"></span></div>
        <div class="modal-features">
          <h3>Product Details</h3>
          <ul>
            <li>✓ Tested & Certified</li>
            <li>✓ 6 Month Warranty</li>
            <li>✓ Free Shipping</li>
            <li>✓ 7 Day Return Policy</li>
          </ul>
        </div>
        <div class="modal-actions">
          <button class="contact-seller-btn">Contact Seller</button>
          <button class="add-cart-btn" id="modalCartBtn">Add to Cart</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===================== CART DRAWER ===================== -->
<div class="cart-backdrop" id="cartBackdrop" onclick="closeCart()"></div>

<div class="cart-drawer" id="cartDrawer">
  <!-- Header -->
  <div class="drawer-header">
    <div class="drawer-title">
      🛒 My Cart
      <span class="drawer-title-count" id="drawerCount">0</span>
    </div>
    <button class="drawer-close" onclick="closeCart()">×</button>
  </div>

  <!-- Empty state -->
  <div class="cart-empty" id="cartEmpty">
    <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="#2e9e5b" stroke-width="1.2">
      <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
      <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
    </svg>
    <p>Your cart is empty</p>
    <small>Add some refurbished tech to get started!</small>
  </div>

  <!-- Items -->
  <div class="cart-items-list" id="cartItemsList" style="display:none"></div>

  <!-- Footer -->
  <div class="drawer-footer" id="drawerFooter" style="display:none">
    <div class="subtotal-row">
      <span class="subtotal-label">Total</span>
      <span class="subtotal-val" id="cartTotal">₹0</span>
    </div>
    <div class="savings-row">
      <span class="savings-label">🌱 You're saving the planet!</span>
      <span class="savings-val">Eco-friendly choice</span>
    </div>
    <button class="checkout-btn">Proceed to Checkout →</button>
    <button class="clear-cart-btn" onclick="clearCart()">Clear Cart</button>
  </div>
</div>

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
// ─── PRODUCT DATA ────────────────────────────────────────────
const productData = {
  'Boat Earbuds':   {category:'Earbuds',   warranty:'6 Months', shipping:'Free', returns:'7 Days', icon:'🎧'},
  'HP Laptop':      {category:'Laptop',    warranty:'1 Year',   shipping:'Free', returns:'7 Days', icon:'💻'},
  'Redmi Phone':    {category:'Mobile',    warranty:'6 Months', shipping:'Free', returns:'7 Days', icon:'📱'},
  'Samsung Phone':  {category:'Mobile',    warranty:'6 Months', shipping:'Free', returns:'7 Days', icon:'📱'},
  'iPhone 8':       {category:'Mobile',    warranty:'6 Months', shipping:'Free', returns:'7 Days', icon:'📱'},
  'Dell Laptop':    {category:'Laptop',    warranty:'1 Year',   shipping:'Free', returns:'7 Days', icon:'💻'},
  'JBL Earbuds':    {category:'Earbuds',   warranty:'6 Months', shipping:'Free', returns:'7 Days', icon:'🎧'},
  'Lenovo Laptop':  {category:'Laptop',    warranty:'1 Year',   shipping:'Free', returns:'7 Days', icon:'💻'},
  'OnePlus Phone':  {category:'Mobile',    warranty:'6 Months', shipping:'Free', returns:'7 Days', icon:'📱'},
};

// ─── CART STATE ──────────────────────────────────────────────
let cart = []; // [{id, name, displayPrice, rawPrice, condition, location, category, qty}]

function getItemId(name){ return name.replace(/\s+/g,'_'); }

// ─── ADD TO CART ─────────────────────────────────────────────
function addToCart(btn, name, displayPrice, rawPrice, condition, location, category){
  const id = getItemId(name);
  const existing = cart.find(i => i.id === id);
  if(existing){
    existing.qty++;
  } else {
    cart.push({id, name, displayPrice, rawPrice, condition, location, category, qty:1});
  }
  // Button feedback
  if(btn){
    btn.textContent = '✓ Added!';
    btn.classList.add('added');
    setTimeout(()=>{ btn.textContent = 'Add to Cart'; btn.classList.remove('added'); }, 1800);
  }
  updateCartUI();
  openCart();
}

// ─── REMOVE ITEM ─────────────────────────────────────────────
function removeItem(id){
  cart = cart.filter(i => i.id !== id);
  updateCartUI();
}

// ─── CHANGE QTY ──────────────────────────────────────────────
function changeQty(id, delta){
  const item = cart.find(i => i.id === id);
  if(!item) return;
  item.qty += delta;
  if(item.qty <= 0){ removeItem(id); return; }
  updateCartUI();
}

// ─── CLEAR CART ──────────────────────────────────────────────
function clearCart(){
  cart = [];
  updateCartUI();
}

// ─── UPDATE ALL CART UI ───────────────────────────────────────
function updateCartUI(){
  const totalQty = cart.reduce((s,i) => s + i.qty, 0);
  const totalPrice = cart.reduce((s,i) => s + i.rawPrice * i.qty, 0);

  // Header badge
  const countEl = document.getElementById('cartCount');
  countEl.textContent = totalQty;
  totalQty > 0 ? countEl.classList.add('show') : countEl.classList.remove('show');

  // Drawer count
  document.getElementById('drawerCount').textContent = totalQty;

  // Empty / items toggle
  const emptyEl = document.getElementById('cartEmpty');
  const listEl  = document.getElementById('cartItemsList');
  const footerEl = document.getElementById('drawerFooter');

  if(cart.length === 0){
    emptyEl.style.display = 'flex';
    listEl.style.display  = 'none';
    footerEl.style.display = 'none';
  } else {
    emptyEl.style.display = 'none';
    listEl.style.display  = 'block';
    footerEl.style.display = 'block';
    renderCartItems();
  }

  // Total
  document.getElementById('cartTotal').textContent = '₹' + totalPrice.toLocaleString('en-IN');
}

// ─── RENDER CART ITEMS ────────────────────────────────────────
function renderCartItems(){
  const listEl = document.getElementById('cartItemsList');
  listEl.innerHTML = cart.map(item => {
    const pd = productData[item.name] || {category:item.category, warranty:'6 Months', shipping:'Free', returns:'7 Days', icon:'📦'};
    const itemTotal = item.rawPrice * item.qty;
    return `
    <div class="cart-item" id="ci-${item.id}">
      <div class="ci-image">
        <div class="ci-image-placeholder">
          <span style="font-size:40px">${pd.icon}</span>
        </div>
      </div>
      <div class="ci-details">
        <div class="ci-name">${item.name}</div>
        <div class="ci-meta-row">
          <span class="ci-badge">${pd.category}</span>
          <span class="ci-verified">✓ Verified</span>
        </div>
        <div class="ci-location">📍 ${item.location}</div>
        <div class="ci-features">
          <div class="ci-feature">Tested &amp; Certified</div>
          <div class="ci-feature">${pd.warranty} Warranty</div>
          <div class="ci-feature">${pd.shipping} Shipping</div>
          <div class="ci-feature">${pd.returns} Day Returns</div>
        </div>
        <div class="ci-actions">
          <div class="ci-qty">
            <button class="qty-btn" onclick="changeQty('${item.id}',-1)">−</button>
            <span class="qty-val">${item.qty}</span>
            <button class="qty-btn" onclick="changeQty('${item.id}',1)">+</button>
            <span style="font-size:12px;color:var(--muted);margin-left:4px;">= ₹${itemTotal.toLocaleString('en-IN')}</span>
          </div>
          <button class="ci-remove" onclick="removeItem('${item.id}')">Remove</button>
        </div>
      </div>
    </div>`;
  }).join('');
}

// ─── OPEN / CLOSE CART ────────────────────────────────────────
function openCart(){
  document.getElementById('cartDrawer').classList.add('open');
  document.getElementById('cartBackdrop').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeCart(){
  document.getElementById('cartDrawer').classList.remove('open');
  document.getElementById('cartBackdrop').classList.remove('open');
  document.body.style.overflow = '';
}

// ─── FILTER / SORT ────────────────────────────────────────────
const searchInput    = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');
const conditionFilter= document.getElementById('conditionFilter');
const sortFilter     = document.getElementById('sortFilter');
const productGrid    = document.getElementById('productGrid');
const cards          = Array.from(document.querySelectorAll('.product-card'));
const resultCount    = document.getElementById('resultCount');

function filterProducts(){
  const s    = searchInput.value.toLowerCase();
  const c    = categoryFilter.value;
  const cond = conditionFilter.value;
  let n = 0;
  cards.forEach(card => {
    const ok = card.innerText.toLowerCase().includes(s)
            && (c==='all'    || card.dataset.category  === c)
            && (cond==='all' || card.dataset.condition === cond);
    card.style.display = ok ? '' : 'none';
    if(ok) n++;
  });
  resultCount.textContent = `${n} product${n!==1?'s':''} found`;
}
sortFilter.addEventListener('change', () => {
  const v = sortFilter.value;
  const arr = [...cards];
  if(v==='price-low')  arr.sort((a,b) => +a.dataset.price - +b.dataset.price);
  if(v==='price-high') arr.sort((a,b) => +b.dataset.price - +a.dataset.price);
  if(v==='name')       arr.sort((a,b) => a.dataset.name.localeCompare(b.dataset.name));
  arr.forEach(c => productGrid.appendChild(c));
});
searchInput.addEventListener('keyup', filterProducts);
categoryFilter.addEventListener('change', filterProducts);
conditionFilter.addEventListener('change', filterProducts);

// ─── QUICK VIEW MODAL ─────────────────────────────────────────
let modalCurrentName = '';
function openModal(title, price, condition, location, image){
  modalCurrentName = title;
  document.getElementById('modalTitle').textContent    = title;
  document.getElementById('modalPrice').textContent    = price;
  document.getElementById('modalCondition').textContent= condition;
  document.getElementById('modalLocation').textContent = location;
  document.getElementById('productModal').classList.add('active');
  document.body.style.overflow = 'hidden';
  // wire the add-to-cart button in modal
  const rawPrice = parseInt(price.replace(/[^\d]/g,''), 10);
  const displayPrice = price.includes(',') ? price : '₹'+rawPrice.toLocaleString('en-IN');
  document.getElementById('modalCartBtn').onclick = () => {
    addToCart(null, title, displayPrice, rawPrice, condition, location, 'product');
    closeModal();
  };
}
function closeModal(){
  document.getElementById('productModal').classList.remove('active');
  document.body.style.overflow = '';
}

// ─── LOAD MORE ────────────────────────────────────────────────
document.getElementById('loadMoreBtn').addEventListener('click', function(){
  this.textContent = 'Loading…'; this.disabled = true;
  setTimeout(() => { this.textContent = 'Load More Products'; this.disabled = false; }, 1000);
});
</script>
</body>
</html>