<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenTech Recycle Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Home.css">
</head>
<body>

<!-- CUSTOM CURSOR -->
<div class="cursor-dot" id="cursorDot"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- HEADER -->
<header class="header" id="header">
    <div class="nav-container">
        <div class="logo-section">
            <div class="logo-icon">
                <svg width="34" height="34" viewBox="0 0 36 36" fill="none">
                    <path d="M18 3L33 12V24L18 33L3 24V12L18 3Z" stroke="#22c55e" stroke-width="1.5" fill="none"/>
                    <path d="M18 9L27 14.5V23L18 27L9 23V14.5L18 9Z" fill="rgba(34,197,94,0.12)"/>
                    <circle cx="18" cy="18" r="4" fill="#22c55e"/>
                </svg>
            </div>
            <span class="site-title">GreenTech</span>
        </div>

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

        <button class="hamburger" id="hamburger">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
    <ul>
        <li><a href="Home.php">Home</a></li>
        <li><a href="Awareness.php">Awareness</a></li>
        <li><a href="Sell.php">Sell E-Waste</a></li>
        <li><a href="Buy_Product.php">Buy Products</a></li>
        <li><a href="Centers.php">Centers</a></li>
        <li><a href="login.php">Login</a></li>
    </ul>
</div>

<!-- HERO -->
<section class="hero" id="home">
    <canvas id="particleCanvas"></canvas>
    <div class="hero-bg-grid"></div>

    <div class="hero-content">
        <div class="hero-badge">
            <span class="badge-pulse"></span>
            E-Waste Platform · India
        </div>
        <h1 class="hero-title">
            <span class="title-line">Recycle Smart.</span>
            <span class="title-line accent-text">Save Earth.</span>
        </h1>
        <p class="hero-sub">Turn your old electronics into valuable resources<br>and protect the environment for generations to come.</p>
        <div class="hero-actions">
            <a href="Sell.php" class="btn-primary">
                <span>Get Started</span>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8H13M9 4L13 8L9 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <a href="Awareness.php" class="btn-ghost">Learn More</a>
        </div>
        <div class="hero-stats">
            <div class="stat-item">
                <span class="stat-num" data-target="12400">0</span><sup>+</sup>
                <span class="stat-label">Devices Recycled</span>
            </div>
            <div class="stat-sep"></div>
            <div class="stat-item">
                <span class="stat-num" data-target="340">0</span><sup>+</sup>
                <span class="stat-label">Collection Centers</span>
            </div>
            <div class="stat-sep"></div>
            <div class="stat-item">
                <span class="stat-num" data-target="8200">0</span><sup>+</sup>
                <span class="stat-label">Happy Users</span>
            </div>
        </div>
    </div>

    <div class="hero-visual">
        <div class="orbit-ring r1"></div>
        <div class="orbit-ring r2"></div>
        <div class="orbit-ring r3"></div>
        <div class="hero-orb">
            <svg width="200" height="200" viewBox="0 0 200 200" fill="none">
                <circle cx="100" cy="100" r="80" stroke="rgba(34,197,94,0.2)" stroke-width="1"/>
                <circle cx="100" cy="100" r="60" stroke="rgba(34,197,94,0.15)" stroke-width="1" stroke-dasharray="3 6"/>
                <circle cx="100" cy="100" r="42" fill="rgba(34,197,94,0.07)" stroke="rgba(34,197,94,0.4)" stroke-width="1.5"/>
                <circle cx="100" cy="100" r="7" fill="#22c55e"/>
                <circle cx="100" cy="100" r="14" fill="rgba(34,197,94,0.2)"/>
                <path d="M72 82 Q82 65 100 66 Q118 67 126 82" stroke="#22c55e" stroke-width="1.8" fill="none" stroke-linecap="round" marker-end="url(#a)"/>
                <path d="M126 82 Q136 100 126 118 Q116 134 100 134" stroke="#22c55e" stroke-width="1.8" fill="none" stroke-linecap="round" marker-end="url(#a)"/>
                <path d="M100 134 Q80 134 72 118 Q65 102 72 82" stroke="#22c55e" stroke-width="1.8" fill="none" stroke-linecap="round" marker-end="url(#a)"/>
                <defs><marker id="a" viewBox="0 0 8 8" refX="6" refY="4" markerWidth="4" markerHeight="4" orient="auto"><path d="M1 1L6 4L1 7" stroke="#22c55e" stroke-width="1.5" fill="none" stroke-linecap="round"/></marker></defs>
                <circle cx="34" cy="100" r="4" fill="#22c55e" opacity="0.5"/>
                <circle cx="166" cy="100" r="4" fill="#22c55e" opacity="0.5"/>
                <circle cx="100" cy="26" r="4" fill="#22c55e" opacity="0.35"/>
                <circle cx="100" cy="174" r="4" fill="#22c55e" opacity="0.35"/>
            </svg>
        </div>
        <div class="float-card fc1"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 2L15 9H22L17 13.5L19 21L12 16.5L5 21L7 13.5L2 9H9L12 2Z" fill="#22c55e"/></svg> Eco Score 98%</div>
        <div class="float-card fc2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" stroke="#4ade80" stroke-width="2" fill="none"/><circle cx="12" cy="10" r="3" fill="#4ade80"/></svg> 340 Centers</div>
        <div class="float-card fc3"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="#22c55e" stroke-width="2"/><path d="M9 12L11 14L15 10" stroke="#22c55e" stroke-width="2" stroke-linecap="round"/></svg> Verified Safe</div>
    </div>

    <div class="scroll-hint">
        <div class="scroll-bar"></div>
        <span>Scroll</span>
    </div>
</section>

<!-- WHY SECTION -->
<section class="why-section" id="why">
    <div class="section-label">Why GreenTech</div>
    <h2 class="section-heading">Recycling made <em>effortless</em></h2>
    <p class="section-desc">We help users safely dispose, recycle, and reuse electronic waste for a sustainable future.</p>

    <div class="why-cards">
        <div class="why-card" style="--i:0">
            <div class="wcard-top">
                <div class="wcard-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M4 7h16M4 12h10M4 17h7" stroke="#22c55e" stroke-width="2" stroke-linecap="round"/><circle cx="18" cy="16" r="4" stroke="#22c55e" stroke-width="1.5" fill="rgba(34,197,94,0.12)"/><path d="M18 14v2l1 1" stroke="#22c55e" stroke-width="1.2" stroke-linecap="round"/></svg>
                </div>
                <span class="wcard-num">01</span>
            </div>
            <h3>Sell E-Waste</h3>
            <p>Give your old devices for safe recycling and earn real value. Quick pickup, fair pricing, zero hassle.</p>
            <a href="Sell.php" class="wcard-link">Sell now <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 8H13M9 4L13 8L9 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        </div>

        <div class="why-card why-card-featured" style="--i:1">
            <div class="wcard-badge">Most Popular</div>
            <div class="wcard-top">
                <div class="wcard-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none"><rect x="3" y="7" width="18" height="13" rx="2" stroke="#22c55e" stroke-width="1.8" fill="rgba(34,197,94,0.1)"/><path d="M8 7V5a4 4 0 018 0v2" stroke="#22c55e" stroke-width="1.8" stroke-linecap="round"/><path d="M10 13l2 2 4-4" stroke="#22c55e" stroke-width="1.8" stroke-linecap="round"/></svg>
                </div>
                <span class="wcard-num">02</span>
            </div>
            <h3>Buy Refurbished</h3>
            <p>Get quality refurbished electronics at affordable prices. Tested, certified, and ready to use.</p>
            <a href="Buy_Product.php" class="wcard-link">Shop now <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 8H13M9 4L13 8L9 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        </div>

        <div class="why-card" style="--i:2">
            <div class="wcard-top">
                <div class="wcard-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="#22c55e" stroke-width="1.8" fill="rgba(34,197,94,0.07)"/><path d="M7.5 12 Q12 6.5 16.5 12 Q12 17.5 7.5 12Z" stroke="#22c55e" stroke-width="1.5" fill="rgba(34,197,94,0.2)"/></svg>
                </div>
                <span class="wcard-num">03</span>
            </div>
            <h3>Eco Friendly</h3>
            <p>Reduce pollution and protect nature with smart recycling. Every single device counts toward a healthier planet.</p>
            <a href="Awareness.php" class="wcard-link">Learn more <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 8H13M9 4L13 8L9 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="features-section" id="features">
    <div class="features-inner">
        <div class="features-left">
            <div class="section-label">Platform Features</div>
            <h2 class="section-heading">Everything you need<br>in <em>one place</em></h2>
            <p class="section-desc">A complete ecosystem for responsible e-waste management, built for everyone.</p>
            <a href="Centers.php" class="btn-primary" style="margin-top:2.5rem;display:inline-flex">
                <span>Find a Center</span>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8H13M9 4L13 8L9 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>

        <div class="features-right">
            <div class="feature-box" style="--i:0">
                <div class="fbox-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M3 9L12 2L21 9V20H15V14H9V20H3V9Z" stroke="#22c55e" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <div class="fbox-text">
                    <h3>Pickup Request</h3>
                    <p>Schedule doorstep pickup for your e-waste in minutes.</p>
                </div>
            </div>

            <div class="feature-box" style="--i:1">
                <div class="fbox-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" stroke="#22c55e" stroke-width="1.8" fill="none"/><circle cx="12" cy="10" r="3" fill="rgba(34,197,94,0.3)" stroke="#22c55e" stroke-width="1.5"/></svg>
                </div>
                <div class="fbox-text">
                    <h3>Collection Centers</h3>
                    <p>Find and navigate to nearby recycling centers instantly.</p>
                </div>
            </div>

            <div class="feature-box" style="--i:2">
                <div class="fbox-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="#22c55e" stroke-width="1.8"/><path d="M20 20L16.65 16.65" stroke="#22c55e" stroke-width="1.8" stroke-linecap="round"/></svg>
                </div>
                <div class="fbox-text">
                    <h3>Waste Identification</h3>
                    <p>Instantly check if your device is recyclable and how.</p>
                </div>
            </div>

            <div class="feature-box" style="--i:3">
                <div class="fbox-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 2L4 6V12C4 16.4 7.4 20.5 12 22C16.6 20.5 20 16.4 20 12V6L12 2Z" stroke="#22c55e" stroke-width="1.8" fill="rgba(34,197,94,0.08)" stroke-linecap="round"/><path d="M9 12L11 14L15 10" stroke="#22c55e" stroke-width="1.8" stroke-linecap="round"/></svg>
                </div>
                <div class="fbox-text">
                    <h3>Secure System</h3>
                    <p>Your data and all requests are always encrypted and safe.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- POPULAR ITEMS — infinite marquee -->
<section class="popular-section" id="items">
    <div class="section-label">What We Accept</div>
    <h2 class="section-heading">Common E-Waste <em>Items</em></h2>
    <p class="section-desc">We accept a wide range of electronic devices for responsible recycling.</p>

    <div class="marquee-wrap">
        <div class="marquee-track">
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="5" y="2" width="14" height="20" rx="2" stroke="#22c55e" stroke-width="1.5"/><circle cx="12" cy="18" r="1" fill="#22c55e"/></svg>Mobile Phones</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="2" y="5" width="20" height="13" rx="2" stroke="#22c55e" stroke-width="1.5"/><path d="M8 21H16M12 18V21" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/></svg>Laptops</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="6" y="4" width="12" height="16" rx="3" stroke="#22c55e" stroke-width="1.5"/><path d="M9 4V2M15 4V2" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/></svg>Chargers</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="7" y="3" width="10" height="18" rx="3" stroke="#22c55e" stroke-width="1.5"/><path d="M10 3V1M14 3V1" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/></svg>Batteries</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="2" y="3" width="20" height="15" rx="2" stroke="#22c55e" stroke-width="1.5"/><path d="M8 21H16M12 18V21" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/></svg>Televisions</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M3 9A9 9 0 0121 9" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/><path d="M6 9A6 6 0 0118 9" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/><rect x="9" y="13" width="6" height="4" rx="1" stroke="#22c55e" stroke-width="1.5"/></svg>Headphones</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="4" y="2" width="16" height="20" rx="2" stroke="#22c55e" stroke-width="1.5"/><path d="M9 7H15M9 11H15M9 15H12" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/></svg>Tablets</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="2" y="6" width="14" height="12" rx="2" stroke="#22c55e" stroke-width="1.5"/><path d="M16 10L22 8V16L16 14" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/></svg>Cameras</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="5" y="2" width="14" height="20" rx="2" stroke="#22c55e" stroke-width="1.5"/><circle cx="12" cy="18" r="1" fill="#22c55e"/></svg>Mobile Phones</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="2" y="5" width="20" height="13" rx="2" stroke="#22c55e" stroke-width="1.5"/><path d="M8 21H16M12 18V21" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/></svg>Laptops</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="6" y="4" width="12" height="16" rx="3" stroke="#22c55e" stroke-width="1.5"/><path d="M9 4V2M15 4V2" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/></svg>Chargers</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="7" y="3" width="10" height="18" rx="3" stroke="#22c55e" stroke-width="1.5"/><path d="M10 3V1M14 3V1" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/></svg>Batteries</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="2" y="3" width="20" height="15" rx="2" stroke="#22c55e" stroke-width="1.5"/><path d="M8 21H16M12 18V21" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/></svg>Televisions</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="4" y="2" width="16" height="20" rx="2" stroke="#22c55e" stroke-width="1.5"/><path d="M9 7H15M9 11H15M9 15H12" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/></svg>Tablets</div>
            <div class="mpill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="2" y="6" width="14" height="12" rx="2" stroke="#22c55e" stroke-width="1.5"/><path d="M16 10L22 8V16L16 14" stroke="#22c55e" stroke-width="1.5" stroke-linecap="round"/></svg>Cameras</div>
        </div>
    </div>
</section>

<!-- CTA BAND -->
<section class="cta-band">
    <div class="cta-glow"></div>
    <div class="cta-inner">
        <h2>Ready to make a difference?</h2>
        <p>Join thousands of users making the planet greener — one device at a time.</p>
        <div class="cta-btns">
            <a href="Sell.php" class="btn-primary">Start Recycling</a>
            <a href="Centers.php" class="btn-ghost">Find a Center</a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-main">
        <div class="footer-brand">
            <div class="logo-section" style="margin-bottom:0.75rem">
                <div class="logo-icon">
                    <svg width="26" height="26" viewBox="0 0 36 36" fill="none">
                        <path d="M18 3L33 12V24L18 33L3 24V12L18 3Z" stroke="#22c55e" stroke-width="1.5" fill="none"/>
                        <circle cx="18" cy="18" r="4" fill="#22c55e"/>
                    </svg>
                </div>
                <span class="site-title" style="font-size:18px">GreenTech</span>
            </div>
            <p class="footer-tagline">Recycling India's future,<br>one device at a time.</p>
        </div>
        <div class="footer-nav">
            <a href="Home.php">Home</a>
            <a href="Awareness.php">Awareness</a>
            <a href="Sell.php">Sell E-Waste</a>
            <a href="Buy_Product.php">Buy Products</a>
            <a href="Centers.php">Centers</a>
            <a href="login.php">Login</a>
        </div>
    </div>
    <div class="footer-bottom">
        <span>© 2026 GreenTech Recycle Hub</span>
        <span class="footer-dot">·</span>
        <span>Designed by Chetan</span>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>
