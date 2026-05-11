<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Awareness - GreenTech</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* ===== ROOT & RESET ===== */
:root {
  --bg:        #f0faf2;
  --bg-card:   #e8f5eb;
  --bg-deep:   #d4edda;
  --green:     #16a34a;
  --green-dark:#14532d;
  --green-mid: #22c55e;
  --green-dim: rgba(22,163,74,0.1);
  --green-glow:rgba(22,163,74,0.25);
  --border:    rgba(22,163,74,0.25);
  --border-strong: rgba(22,163,74,0.45);
  --text:      #0f2d1c;
  --text-mid:  #2d5a3d;
  --text-muted:#5a7a63;
  --white:     #ffffff;
  --red:       #dc2626;
  --red-dim:   rgba(220,38,38,0.08);
}

*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior:smooth; }

body {
  background: var(--bg);
  color: var(--text);
  font-family: 'DM Sans', sans-serif;
  overflow-x: hidden;
}

::-webkit-scrollbar { width:6px; }
::-webkit-scrollbar-track { background: var(--bg-card); }
::-webkit-scrollbar-thumb { background: var(--green); border-radius:3px; }

/* ===== HEADER ===== */
.header {
  background: rgba(240,250,242,0.88);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  padding: 0 60px;
  position: fixed;
  width: 100%;
  z-index: 1000;
  border-bottom: 1px solid var(--border);
  height: 76px;
  display: flex;
  align-items: center;
}

.nav-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
}

.logo-section {
  display: flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
}

.site-title {
  font-family: 'Syne', sans-serif;
  color: var(--green-dark);
  font-size: 20px;
  font-weight: 800;
  letter-spacing: 2px;
  text-transform: uppercase;
}

.navbar ul {
  display: flex;
  list-style: none;
  align-items: center;
  gap: 4px;
}

.navbar ul li a {
  color: var(--text-mid);
  text-decoration: none;
  padding: 7px 14px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  transition: 0.2s;
}

.navbar ul li a:hover {
  color: var(--green-dark);
  background: var(--green-dim);
}

.nav-cta {
  background: var(--green) !important;
  color: #fff !important;
  font-weight: 700 !important;
  border-radius: 8px !important;
  padding: 8px 20px !important;
}

.nav-cta:hover {
  background: var(--green-dark) !important;
  box-shadow: 0 4px 16px var(--green-glow);
  transform: translateY(-1px);
}

.hamburger {
  display: none;
  flex-direction: column;
  gap: 5px;
  cursor: pointer;
  padding: 8px;
  background: none;
  border: none;
}

.hamburger span {
  display: block;
  width: 24px;
  height: 2px;
  background: var(--green-dark);
  border-radius: 2px;
  transition: 0.3s;
}

.hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.hamburger.open span:nth-child(2) { opacity: 0; }
.hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

.mobile-menu {
  display: none;
  position: fixed;
  top: 76px;
  left: 0; right: 0;
  background: var(--bg);
  border-bottom: 1px solid var(--border);
  padding: 20px 24px;
  z-index: 999;
}

.mobile-menu.open { display: block; }

.mobile-menu ul { list-style: none; display: flex; flex-direction: column; gap: 4px; }
.mobile-menu ul li a {
  color: var(--text);
  text-decoration: none;
  display: block;
  padding: 12px 14px;
  border-radius: 8px;
  font-size: 15px;
  font-weight: 500;
  transition: 0.2s;
}
.mobile-menu ul li a:hover { background: var(--green-dim); color: var(--green-dark); }

/* ===== HERO ===== */
.awareness-hero {
  min-height: 58vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-align: center;
  padding: 120px 40px 80px;
  position: relative;
  overflow: hidden;
  background: linear-gradient(160deg, #e8f5eb 0%, #f0faf2 40%, #d4edda 100%);
}

.awareness-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background:
    radial-gradient(circle at 25% 40%, rgba(22,163,74,0.12) 0%, transparent 55%),
    radial-gradient(circle at 75% 60%, rgba(34,197,94,0.08) 0%, transparent 50%);
}

.awareness-hero::after {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(22,163,74,0.07) 1px, transparent 1px),
    linear-gradient(90deg, rgba(22,163,74,0.07) 1px, transparent 1px);
  background-size: 48px 48px;
  mask-image: radial-gradient(ellipse at center, black 20%, transparent 72%);
}

.hero-badge {
  position: relative;
  z-index: 1;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(22,163,74,0.12);
  border: 1px solid var(--border-strong);
  border-radius: 50px;
  padding: 6px 18px;
  font-size: 12px;
  color: var(--green-dark);
  font-weight: 700;
  letter-spacing: 1.2px;
  text-transform: uppercase;
  margin-bottom: 22px;
  animation: fadeUp 0.6s ease both;
}

.hero-badge::before {
  content: '';
  width: 6px;
  height: 6px;
  background: var(--green);
  border-radius: 50%;
  animation: pulse-dot 2s infinite;
}

@keyframes pulse-dot {
  0%,100% { opacity:1; transform:scale(1); }
  50% { opacity:0.5; transform:scale(0.75); }
}

.awareness-hero h1 {
  position: relative;
  z-index: 1;
  font-family: 'Syne', sans-serif;
  font-size: clamp(36px, 6vw, 68px);
  font-weight: 800;
  line-height: 1.1;
  margin-bottom: 18px;
  color: var(--text);
  animation: fadeUp 0.7s 0.1s ease both;
}

.awareness-hero h1 span { color: var(--green); }

.awareness-hero p {
  position: relative;
  z-index: 1;
  color: var(--text-muted);
  font-size: 17px;
  max-width: 500px;
  line-height: 1.75;
  animation: fadeUp 0.7s 0.2s ease both;
}

@keyframes fadeUp {
  from { opacity:0; transform:translateY(22px); }
  to   { opacity:1; transform:translateY(0); }
}

/* ===== STATS STRIP ===== */
.stats-strip {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 1px;
  background: var(--border);
  border-top: 1px solid var(--border);
  border-bottom: 1px solid var(--border);
}

.stat-item {
  background: var(--white);
  padding: 36px 20px;
  text-align: center;
  transition: background 0.2s;
}

.stat-item:hover { background: var(--bg-card); }

.stat-number {
  font-family: 'Syne', sans-serif;
  font-size: 34px;
  font-weight: 800;
  color: var(--green);
  display: block;
}

.stat-label {
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 5px;
  line-height: 1.4;
}

/* ===== CONTENT SECTIONS ===== */
.content-section {
  padding: 90px 80px;
  background: var(--bg);
}

.content-section.alt {
  background: var(--white);
}

.section-label {
  display: inline-block;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--green);
  margin-bottom: 10px;
}

.content-section h2 {
  font-family: 'Syne', sans-serif;
  font-size: clamp(24px, 3vw, 36px);
  font-weight: 800;
  margin-bottom: 14px;
  text-align: center;
  color: var(--text);
}

.content-section > p,
.section-desc {
  color: var(--text-muted);
  max-width: 600px;
  margin: 0 auto 48px;
  text-align: center;
  line-height: 1.8;
  font-size: 15.5px;
}

/* ===== CARDS ===== */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 20px;
  margin-top: 36px;
}

.card {
  background: var(--white);
  border: 1px solid var(--border);
  padding: 28px 24px;
  border-radius: 16px;
  transition: 0.3s cubic-bezier(0.34,1.56,0.64,1);
  position: relative;
  overflow: hidden;
}

.card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, transparent, var(--green), transparent);
  transform: scaleX(0);
  transition: 0.4s;
}

.card:hover::before { transform: scaleX(1); }

.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 16px 48px rgba(22,163,74,0.12), 0 2px 8px rgba(0,0,0,0.06);
  border-color: var(--border-strong);
}

.card-icon {
  width: 48px;
  height: 48px;
  background: var(--green-dim);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  margin-bottom: 16px;
}

.card h3 {
  font-family: 'Syne', sans-serif;
  font-size: 16px;
  font-weight: 700;
  margin-bottom: 8px;
  color: var(--text);
}

.card p {
  color: var(--text-muted);
  font-size: 13.5px;
  line-height: 1.7;
}

/* ===== VIDEO SECTION ===== */
.video-section {
  padding: 90px 80px;
  background: var(--white);
}

.video-section-header {
  text-align: center;
  margin-bottom: 50px;
}

.video-section-header .section-label { display: block; margin-bottom: 10px; }

.video-section-header h2 {
  font-family: 'Syne', sans-serif;
  font-size: clamp(24px, 3vw, 36px);
  font-weight: 800;
  color: var(--text);
  margin-bottom: 12px;
}

.video-section-header p {
  color: var(--text-muted);
  font-size: 15px;
  max-width: 480px;
  margin: 0 auto;
  line-height: 1.75;
}

/* Vertical (portrait) video grid — 3 columns of tall cards */
.video-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}

.video-card {
  border-radius: 18px;
  overflow: hidden;
  background: var(--bg-card);
  border: 1px solid var(--border);
  display: flex;
  flex-direction: column;
  transition: 0.3s cubic-bezier(0.34,1.56,0.64,1);
  box-shadow: 0 2px 12px rgba(22,163,74,0.07);
}

.video-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 18px 50px rgba(22,163,74,0.15), 0 2px 8px rgba(0,0,0,0.06);
  border-color: var(--border-strong);
}

/* Portrait (9:16) wrapper */
.video-wrapper {
  position: relative;
  width: 100%;
  padding-top: 177.78%; /* 16:9 flipped → 9:16 portrait */
  background: #0f2d1c;
  overflow: hidden;
}

.video-wrapper iframe,
.video-wrapper video {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  border: none;
  object-fit: cover;
}

/* Play overlay for non-iframe videos */
.video-overlay {
  position: absolute;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(15,45,28,0.35);
  cursor: pointer;
  transition: background 0.25s;
  z-index: 2;
}

.video-overlay:hover { background: rgba(15,45,28,0.15); }

.video-overlay svg {
  width: 56px;
  height: 56px;
  filter: drop-shadow(0 2px 12px rgba(0,0,0,0.5));
  transition: transform 0.25s;
}

.video-overlay:hover svg { transform: scale(1.12); }

.video-card-body {
  padding: 20px 18px;
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.video-tag {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: var(--green);
  background: var(--green-dim);
  border-radius: 30px;
  padding: 3px 10px;
  align-self: flex-start;
}

.video-card-body h4 {
  font-family: 'Syne', sans-serif;
  font-size: 15px;
  font-weight: 700;
  color: var(--text);
  line-height: 1.4;
}

.video-card-body p {
  font-size: 13px;
  color: var(--text-muted);
  line-height: 1.6;
  flex: 1;
}

.video-meta {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 4px;
}

.video-meta span { display: flex; align-items: center; gap: 3px; }

/* ===== TIPS SECTION ===== */
.tips-section {
  padding: 90px 80px;
  background: var(--bg);
}

.tips-section-header {
  text-align: center;
  margin-bottom: 48px;
}

.tips-section-header .section-label { display:block; margin-bottom:10px; }

.tips-section-header h2 {
  font-family: 'Syne', sans-serif;
  font-size: clamp(24px, 3vw, 36px);
  font-weight: 800;
  margin-bottom: 10px;
  color: var(--text);
}

.tips-section-header p { color: var(--text-muted); font-size:15px; }

.tips-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 18px;
}

.tip-card {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 24px 22px;
  display: flex;
  gap: 16px;
  align-items: flex-start;
  transition: 0.25s;
}

.tip-card:hover {
  border-color: var(--border-strong);
  transform: translateY(-3px);
  box-shadow: 0 10px 32px rgba(22,163,74,0.1);
}

.tip-number {
  width: 36px;
  height: 36px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: 15px;
  flex-shrink: 0;
}

.tip-number.do {
  background: rgba(22,163,74,0.12);
  color: var(--green);
}

.tip-number.dont {
  background: var(--red-dim);
  color: var(--red);
}

.tip-content h4 {
  font-family: 'Syne', sans-serif;
  font-weight: 700;
  margin-bottom: 5px;
  font-size: 14.5px;
  color: var(--text);
}

.tip-content p {
  color: var(--text-muted);
  font-size: 13px;
  line-height: 1.6;
}

/* ===== QUIZ SECTION ===== */
.quiz-section {
  padding: 90px 80px;
  background: var(--white);
}

.quiz-header {
  text-align: center;
  margin-bottom: 40px;
}

.quiz-header .section-label { display:block; margin-bottom:10px; }

.quiz-header h2 {
  font-family: 'Syne', sans-serif;
  font-size: clamp(24px, 3vw, 36px);
  font-weight: 800;
  margin-bottom: 10px;
  color: var(--text);
}

.quiz-header p { color: var(--text-muted); font-size:15px; }

.quiz-box {
  max-width: 660px;
  margin: 0 auto;
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 40px;
}

.quiz-progress { display:flex; gap:6px; margin-bottom:28px; }

.quiz-progress-dot {
  height: 4px;
  flex: 1;
  background: rgba(22,163,74,0.15);
  border-radius: 2px;
  transition: 0.3s;
}

.quiz-progress-dot.active { background: var(--green); }
.quiz-progress-dot.done   { background: var(--green-dark); opacity:0.6; }

.question-text {
  font-family: 'Syne', sans-serif;
  font-size: 19px;
  font-weight: 700;
  margin-bottom: 22px;
  line-height: 1.4;
  color: var(--text);
}

.quiz-options { display:grid; gap:10px; }

.quiz-option {
  padding: 13px 18px;
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: 10px;
  color: var(--text);
  cursor: pointer;
  text-align: left;
  font-size: 14.5px;
  font-family: 'DM Sans', sans-serif;
  transition: 0.2s;
  display: flex;
  align-items: center;
  gap: 12px;
}

.quiz-option:hover {
  border-color: var(--green);
  background: var(--green-dim);
  transform: translateX(3px);
}

.quiz-option.correct {
  border-color: var(--green);
  background: rgba(22,163,74,0.1);
  color: var(--green-dark);
}

.quiz-option.wrong {
  border-color: var(--red);
  background: var(--red-dim);
  color: var(--red);
}

.quiz-option.disabled { pointer-events: none; }

.option-letter {
  width: 26px;
  height: 26px;
  border-radius: 7px;
  background: var(--bg-card);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 11px;
  font-weight: 700;
  flex-shrink: 0;
  color: var(--green-dark);
}

.quiz-feedback {
  margin-top: 18px;
  padding: 13px 16px;
  border-radius: 10px;
  font-size: 13.5px;
  display: none;
  animation: fadeUp 0.3s ease;
}

.quiz-feedback.correct-fb {
  background: rgba(22,163,74,0.1);
  border: 1px solid rgba(22,163,74,0.3);
  color: var(--green-dark);
  display: block;
}

.quiz-feedback.wrong-fb {
  background: var(--red-dim);
  border: 1px solid rgba(220,38,38,0.25);
  color: var(--red);
  display: block;
}

.quiz-nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 22px;
}

.quiz-count { font-size: 13px; color: var(--text-muted); }

.quiz-btn {
  padding: 10px 26px;
  background: var(--green);
  border: none;
  border-radius: 10px;
  color: #fff;
  font-weight: 700;
  font-family: 'Syne', sans-serif;
  cursor: pointer;
  transition: 0.25s;
  font-size: 14px;
}

.quiz-btn:hover {
  background: var(--green-dark);
  box-shadow: 0 0 18px var(--green-glow);
  transform: translateY(-2px);
}

.quiz-btn:disabled {
  opacity: 0.35;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
}

.quiz-result { text-align:center; display:none; }
.quiz-result.show { display:block; }

.result-score {
  font-family: 'Syne', sans-serif;
  font-size: 68px;
  font-weight: 800;
  color: var(--green);
  line-height: 1;
}

.result-label {
  color: var(--text-muted);
  font-size: 15px;
  margin-top: 8px;
  margin-bottom: 24px;
}

/* ===== IMPACT / COUNTER ===== */
.impact-section {
  padding: 80px;
  background: var(--bg);
  text-align: center;
}

.impact-section h2 {
  font-family: 'Syne', sans-serif;
  font-size: clamp(24px, 3vw, 36px);
  font-weight: 800;
  color: var(--text);
  margin-bottom: 10px;
}

.impact-section > p {
  color: var(--text-muted);
  margin-bottom: 0;
  font-size: 15px;
}

.counter-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
  gap: 20px;
  margin-top: 46px;
}

.counter-card {
  padding: 32px 18px;
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: 16px;
  transition: 0.3s;
}

.counter-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 16px 40px rgba(22,163,74,0.12);
  border-color: var(--border-strong);
}

.counter-icon { font-size: 32px; margin-bottom: 10px; }

.counter-num {
  font-family: 'Syne', sans-serif;
  font-size: 44px;
  font-weight: 800;
  color: var(--green);
  display: block;
  line-height: 1;
}

.counter-desc { font-size: 12.5px; color: var(--text-muted); margin-top: 7px; }

/* ===== CTA ===== */
.cta-section {
  padding: 100px 80px;
  text-align: center;
  background: linear-gradient(135deg, var(--green-dark) 0%, #166534 50%, #15803d 100%);
  position: relative;
  overflow: hidden;
}

.cta-section::before {
  content: '';
  position: absolute;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  width: 700px; height: 700px;
  background: radial-gradient(circle, rgba(255,255,255,0.07) 0%, transparent 70%);
}

.cta-section::after {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
  background-size: 44px 44px;
}

.cta-section h2 {
  font-family: 'Syne', sans-serif;
  font-size: clamp(26px, 4vw, 44px);
  font-weight: 800;
  position: relative;
  z-index: 1;
  margin-bottom: 14px;
  color: #fff;
}

.cta-section p {
  color: rgba(255,255,255,0.75);
  position: relative;
  z-index: 1;
  margin-bottom: 34px;
  font-size: 16px;
}

.cta-buttons {
  display: flex;
  gap: 14px;
  justify-content: center;
  flex-wrap: wrap;
  position: relative;
  z-index: 1;
}

.cta-btn {
  padding: 13px 30px;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 700;
  font-family: 'Syne', sans-serif;
  cursor: pointer;
  transition: 0.25s;
  text-decoration: none;
  display: inline-block;
}

.cta-btn.primary {
  background: #fff;
  color: var(--green-dark);
  border: none;
}

.cta-btn.primary:hover {
  background: var(--bg-card);
  box-shadow: 0 0 28px rgba(255,255,255,0.3);
  transform: translateY(-2px);
}

.cta-btn.secondary {
  background: transparent;
  color: #fff;
  border: 1px solid rgba(255,255,255,0.35);
}

.cta-btn.secondary:hover {
  border-color: #fff;
  background: rgba(255,255,255,0.1);
  transform: translateY(-2px);
}

/* ===== FOOTER ===== */
.footer {
  background: var(--white);
  border-top: 1px solid var(--border);
  padding: 36px 80px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 18px;
}

.footer-left { display:flex; align-items:center; gap:12px; }

.footer-title {
  font-family: 'Syne', sans-serif;
  font-weight: 800;
  color: var(--green-dark);
  font-size: 17px;
}

.footer-text { color: var(--text-muted); font-size: 13px; }

.footer-links { display:flex; gap:22px; }

.footer-links a {
  color: var(--text-muted);
  text-decoration: none;
  font-size: 13px;
  transition: 0.2s;
}

.footer-links a:hover { color: var(--green-dark); }

/* ===== TOAST ===== */
.toast {
  position: fixed;
  bottom: 30px; right: 30px;
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 14px 22px;
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 14px;
  color: var(--text);
  box-shadow: 0 10px 36px rgba(22,163,74,0.15);
  transform: translateY(80px);
  opacity: 0;
  transition: 0.4s cubic-bezier(0.34,1.56,0.64,1);
  z-index: 9999;
}

.toast.show { transform:translateY(0); opacity:1; }
.toast-icon { font-size:18px; }

/* ===== RESPONSIVE ===== */
@media (max-width: 1024px) {
  .video-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
  .header { padding: 0 24px; }
  .hamburger { display:flex; }
  .navbar { display:none; }

  .content-section,
  .quiz-section,
  .impact-section,
  .tips-section,
  .video-section { padding: 56px 22px; }

  .cta-section { padding: 70px 22px; }
  .footer { padding: 28px 22px; flex-direction:column; align-items:flex-start; }
  .footer-links { flex-wrap:wrap; gap:14px; }
  .quiz-box { padding: 26px 18px; }
  .video-grid { grid-template-columns: 1fr 1fr; gap:14px; }
}

@media (max-width: 520px) {
  .video-grid { grid-template-columns: 1fr; max-width: 320px; margin: 0 auto; }
}
</style>
</head>

<body>

<!-- HEADER -->
<header class="header" id="header">
  <div class="nav-container">
    <div class="logo-section">
      <svg width="32" height="32" viewBox="0 0 36 36" fill="none">
        <path d="M18 3L33 12V24L18 33L3 24V12L18 3Z" stroke="#16a34a" stroke-width="1.5" fill="none"/>
        <path d="M18 9L27 14.5V23L18 27L9 23V14.5L18 9Z" fill="rgba(22,163,74,0.15)"/>
        <circle cx="18" cy="18" r="4" fill="#16a34a"/>
      </svg>
      <span class="site-title">GreenTech</span>
    </div>

    <nav class="navbar">
      <ul>
        <li><a href="Home.php">Home</a></li>
        <li><a href="Awareness.php">Awareness</a></li>
        <li><a href="Sell.php">Sell E-Waste</a></li>
        <li><a href="Buy_Product.php">Buy Products</a></li>
        <li><a href="Centers.php">Centers</a></li>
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
    <li><a href="L.php">Login</a></li>
  </ul>
</div>

<!-- HERO -->
<section class="awareness-hero">
  <div class="hero-badge">♻️ E-Waste Education</div>
  <h1>Know the Impact.<br><span>Act for Change.</span></h1>
  <p>Understand the real cost of electronic waste — and how responsible recycling protects our planet and communities.</p>
</section>

<!-- STATS STRIP -->
<div class="stats-strip">
  <div class="stat-item">
    <span class="stat-number" data-target="53.6">0</span>
    <div class="stat-label">Million tonnes of e-waste/year</div>
  </div>
  <div class="stat-item">
    <span class="stat-number" data-target="17.4">0</span>
    <div class="stat-label">% officially recycled globally</div>
  </div>
  <div class="stat-item">
    <span class="stat-number" data-target="62.5">0</span>
    <div class="stat-label">Billion $ in recoverable materials</div>
  </div>
  <div class="stat-item">
    <span class="stat-number" data-target="180">0</span>
    <div class="stat-label">Countries affected by e-waste</div>
  </div>
</div>

<!-- WHAT IS E-WASTE -->
<section class="content-section">
  <span class="section-label">The Problem</span>
  <h2>What is E-Waste?</h2>
  <p>Electronic waste refers to discarded electrical or electronic devices. Improper disposal of these materials causes severe environmental and health consequences worldwide.</p>
  <div class="cards">
    <div class="card">
      <div class="card-icon">📱</div>
      <h3>Consumer Electronics</h3>
      <p>Phones, tablets, laptops, and cameras that are no longer in use or have been replaced.</p>
    </div>
    <div class="card">
      <div class="card-icon">🔋</div>
      <h3>Batteries & Chargers</h3>
      <p>Lithium, lead-acid, and NiCd batteries contain heavy metals that leach into soil and water.</p>
    </div>
    <div class="card">
      <div class="card-icon">🖥️</div>
      <h3>Large Appliances</h3>
      <p>Televisions, refrigerators, and washing machines contain hazardous refrigerants and chemicals.</p>
    </div>
    <div class="card">
      <div class="card-icon">💡</div>
      <h3>Lighting Equipment</h3>
      <p>Fluorescent tubes and energy saving bulbs contain mercury, a potent neurotoxin.</p>
    </div>
  </div>
</section>

<!-- DANGERS -->
<section class="content-section alt">
  <span class="section-label">Health & Environment</span>
  <h2>Why E-Waste is Dangerous</h2>
  <p>When e-waste is burned or dumped in landfills, toxic substances are released into the environment with lasting consequences.</p>
  <div class="cards">
    <div class="card">
      <div class="card-icon">🌍</div>
      <h3>Soil Pollution</h3>
      <p>Lead, mercury, and cadmium leach into the ground, killing microorganisms and making farmland infertile for decades.</p>
    </div>
    <div class="card">
      <div class="card-icon">💧</div>
      <h3>Water Contamination</h3>
      <p>Toxic chemicals seep into groundwater and rivers, poisoning drinking water supplies for entire communities.</p>
    </div>
    <div class="card">
      <div class="card-icon">🫁</div>
      <h3>Air Pollution</h3>
      <p>Burning e-waste releases dioxins and furans that cause respiratory illness and long-term lung damage.</p>
    </div>
    <div class="card">
      <div class="card-icon">🧠</div>
      <h3>Neurological Damage</h3>
      <p>Lead and mercury exposure — especially in children — causes irreversible brain and nervous system damage.</p>
    </div>
  </div>
</section>

<!-- BENEFITS -->
<section class="content-section">
  <span class="section-label">The Solution</span>
  <h2>Benefits of Responsible Recycling</h2>
  <p>Recycling e-waste correctly creates a chain of positive impacts — for communities, economies, and the environment.</p>
  <div class="cards">
    <div class="card">
      <div class="card-icon">🌱</div>
      <h3>Protect Ecosystems</h3>
      <p>Proper disposal prevents toxins from entering natural habitats and destroying biodiversity.</p>
    </div>
    <div class="card">
      <div class="card-icon">⚡</div>
      <h3>Save Energy</h3>
      <p>Recovering metals from e-waste uses up to 95% less energy than extracting them from raw ore.</p>
    </div>
    <div class="card">
      <div class="card-icon">💎</div>
      <h3>Recover Valuable Metals</h3>
      <p>Gold, silver, copper, and palladium are found in circuit boards and can be recovered and reused.</p>
    </div>
    <div class="card">
      <div class="card-icon">👷</div>
      <h3>Create Green Jobs</h3>
      <p>The e-waste recycling industry generates sustainable employment in collection, processing, and refurbishment.</p>
    </div>
  </div>
</section>

<!-- ===== VERTICAL VIDEO GRID ===== -->
<section class="video-section">
  <div class="video-section-header">
    <span class="section-label">Watch & Learn</span>
    <h2>E-Waste Awareness Videos</h2>
    <p>Short, impactful videos that show the real story behind your old devices and what happens when they're recycled right.</p>
  </div>

  <div class="video-grid">

    <!-- VIDEO 1 — YouTube embed (portrait crop via params) -->
    <div class="video-card">
  <div class="video-wrapper">
    <iframe
      src="https://www.youtube.com/embed/VJNQLLeLJQw"
      title="What Happens to Your Old Phone?"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
      allowfullscreen>
    </iframe>
  </div>

  <div class="video-card-body">
    <span class="video-tag">📱 Phones</span>


<h4>What Happens to Your Old Phone?</h4>

<p>
  Trace the journey of a discarded smartphone —
  from your drawer to a recycling facility.
</p>

<div class="video-meta">
  <span>⏱ 5 min</span>
  <span>·</span>
  <span>🎓 Educational</span>
</div>


  </div>
</div>


    <!-- VIDEO 2 -->
    <div class="video-card">

  <div class="video-wrapper">
    <iframe
      src="https://www.youtube.com/embed/nBYanhmR6vE"
      title="What Happens to Your Old Phone?"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
      allowfullscreen>
    </iframe>
  </div>

  <div class="video-card-body">


<span class="video-tag">📱 Phones</span>

<h4>What Happens to Your Old Phone?</h4>

<p>
  Trace the journey of a discarded smartphone —
  from your drawer to a recycling facility.
</p>

<div class="video-meta">
  <span>⏱ 5 min</span>
  <span>·</span>
  <span>🎓 Educational</span>
</div>


  </div>

</div>


    <!-- VIDEO 3 -->
   <div class="video-card">

  <div class="video-wrapper">
    <iframe
      src="https://www.youtube.com/embed/1oXjBv3Vfys"
      title="Toxic Truth: E-Waste in Developing Nations"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
      allowfullscreen>
    </iframe>
  </div>

  <div class="video-card-body">

```
<span class="video-tag">⚠️ Health Risk</span>

<h4>Toxic Truth: E-Waste in Developing Nations</h4>

<p>
  How informal recycling practices harm workers
  and communities in the Global South.
</p>

<div class="video-meta">
  <span>⏱ 12 min</span>
  <span>·</span>
  <span>🎥 Investigative</span>
</div>
```

  </div>

</div>

</section>

<!-- DO'S & DONT'S -->
<section class="tips-section">
  <div class="tips-section-header">
    <span class="section-label">Best Practices</span>
    <h2>Do's & Don'ts</h2>
    <p>Simple habits that make a big difference in reducing e-waste harm.</p>
  </div>
  <div class="tips-grid">
    <div class="tip-card">
      <div class="tip-number do">✔</div>
      <div class="tip-content">
        <h4>Use Certified Centers</h4>
        <p>Always drop off electronics at certified e-waste collection or recycling centers like GreenTech.</p>
      </div>
    </div>
    <div class="tip-card">
      <div class="tip-number dont">✖</div>
      <div class="tip-content">
        <h4>Never Trash Electronics</h4>
        <p>Don't throw phones, batteries, or chargers in regular bins — they end up in landfills and leach toxins.</p>
      </div>
    </div>
    <div class="tip-card">
      <div class="tip-number do">✔</div>
      <div class="tip-content">
        <h4>Repair Before Replacing</h4>
        <p>Fixing a device extends its life and keeps toxic materials out of the waste stream longer.</p>
      </div>
    </div>
    <div class="tip-card">
      <div class="tip-number dont">✖</div>
      <div class="tip-content">
        <h4>Don't Burn E-Waste</h4>
        <p>Burning electronics releases highly toxic fumes including lead, mercury, and dioxin compounds.</p>
      </div>
    </div>
    <div class="tip-card">
      <div class="tip-number do">✔</div>
      <div class="tip-content">
        <h4>Donate Working Devices</h4>
        <p>A working device passed on to someone in need is far better than prematurely recycling it.</p>
      </div>
    </div>
    <div class="tip-card">
      <div class="tip-number dont">✖</div>
      <div class="tip-content">
        <h4>Avoid Informal Recyclers</h4>
        <p>Unregulated recyclers often use dangerous methods that harm workers and the environment.</p>
      </div>
    </div>
  </div>
</section>

<!-- QUIZ -->
<section class="quiz-section">
  <div class="quiz-header">
    <span class="section-label">Test Your Knowledge</span>
    <h2>E-Waste Quiz</h2>
    <p>How much do you know about electronic waste? Take this quick quiz!</p>
  </div>

  <div class="quiz-box">
    <div class="quiz-progress" id="quizProgress"></div>
    <div id="quizContent">
      <div class="question-text" id="questionText"></div>
      <div class="quiz-options" id="quizOptions"></div>
      <div class="quiz-feedback" id="quizFeedback"></div>
      <div class="quiz-nav">
        <span class="quiz-count" id="quizCount"></span>
        <button class="quiz-btn" id="quizNext" disabled>Next →</button>
      </div>
    </div>
    <div class="quiz-result" id="quizResult">
      <div style="font-size:48px;margin-bottom:16px;">🏆</div>
      <div class="result-score" id="resultScore"></div>
      <div class="result-label" id="resultLabel"></div>
      <button class="quiz-btn" onclick="restartQuiz()">Retake Quiz</button>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <h2>Ready to Make a Difference?</h2>
  <p>Join thousands of responsible citizens already using GreenTech to recycle their e-waste safely.</p>
  <div class="cta-buttons">
    <a href="Sell.php" class="cta-btn primary">♻️ Sell Your E-Waste</a>
    <a href="Centers.php" class="cta-btn secondary">📍 Find a Center</a>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-left">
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
// ── HAMBURGER ──
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');
hamburger && hamburger.addEventListener('click', () => {
  hamburger.classList.toggle('open');
  mobileMenu.classList.toggle('open');
});
mobileMenu && mobileMenu.querySelectorAll('a').forEach(a => {
  a.addEventListener('click', () => {
    hamburger.classList.remove('open');
    mobileMenu.classList.remove('open');
  });
});

// ── STAT COUNTER ──
function countUp(el, target, duration = 1800) {
  const isDecimal = String(target).includes('.');
  const start = performance.now();
  const update = (time) => {
    const p = Math.min((time - start) / duration, 1);
    const eased = 1 - Math.pow(1 - p, 3);
    el.textContent = isDecimal
      ? (eased * target).toFixed(1)
      : Math.floor(eased * target).toLocaleString('en-IN');
    if (p < 1) requestAnimationFrame(update);
    else el.textContent = isDecimal ? target.toFixed(1) : target.toLocaleString('en-IN');
  };
  requestAnimationFrame(update);
}

const statEls = document.querySelectorAll('.stat-number[data-target]');
let counted = false;
const obs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting && !counted) {
      counted = true;
      statEls.forEach(el => countUp(el, parseFloat(el.dataset.target)));
    }
  });
}, { threshold: 0.5 });
if (statEls.length) obs.observe(document.querySelector('.stats-strip'));

// ── QUIZ ──
const questions = [
  {
    q: "How much e-waste is generated globally each year?",
    options: ["10 million tonnes","53.6 million tonnes","2 million tonnes","100 million tonnes"],
    correct: 1,
    explanation: "The world generates about 53.6 million metric tonnes of e-waste annually."
  },
  {
    q: "What percentage of global e-waste is formally recycled?",
    options: ["50%","80%","17.4%","35%"],
    correct: 2,
    explanation: "Only about 17.4% of e-waste is formally collected and recycled worldwide."
  },
  {
    q: "Which toxic metal is commonly found in old CRT monitors?",
    options: ["Gold","Lead","Platinum","Iron"],
    correct: 1,
    explanation: "CRT monitors contain significant amounts of lead, a potent neurotoxin."
  },
  {
    q: "How much energy is saved by recycling metals vs. mining new ones?",
    options: ["10%","50%","Up to 95%","25%"],
    correct: 2,
    explanation: "Recovering metals from e-waste can use up to 95% less energy than mining."
  },
  {
    q: "Which of these actions is BEST for an old but still working smartphone?",
    options: ["Throw it away","Burn it","Donate or sell it","Bury it in soil"],
    correct: 2,
    explanation: "Donating or selling a working device extends its life and reduces waste."
  }
];

let current = 0, score = 0, answered = false;

function buildProgress() {
  const prog = document.getElementById('quizProgress');
  prog.innerHTML = '';
  questions.forEach((_, i) => {
    const d = document.createElement('div');
    d.className = 'quiz-progress-dot' + (i < current ? ' done' : i === current ? ' active' : '');
    prog.appendChild(d);
  });
}

function loadQuestion() {
  answered = false;
  const q = questions[current];
  document.getElementById('questionText').textContent = q.q;
  document.getElementById('quizCount').textContent = `Question ${current + 1} of ${questions.length}`;
  document.getElementById('quizNext').disabled = true;

  const fb = document.getElementById('quizFeedback');
  fb.className = 'quiz-feedback';
  fb.textContent = '';

  const opts = document.getElementById('quizOptions');
  opts.innerHTML = '';
  const letters = ['A','B','C','D'];
  q.options.forEach((opt, i) => {
    const btn = document.createElement('button');
    btn.className = 'quiz-option';
    btn.innerHTML = `<span class="option-letter">${letters[i]}</span>${opt}`;
    btn.addEventListener('click', () => selectAnswer(i));
    opts.appendChild(btn);
  });
  buildProgress();
}

function selectAnswer(idx) {
  if (answered) return;
  answered = true;
  const q = questions[current];
  const opts = document.querySelectorAll('.quiz-option');
  const fb = document.getElementById('quizFeedback');

  opts.forEach(o => o.classList.add('disabled'));

  if (idx === q.correct) {
    opts[idx].classList.add('correct');
    fb.className = 'quiz-feedback correct-fb';
    fb.textContent = '✓ Correct! ' + q.explanation;
    score++;
  } else {
    opts[idx].classList.add('wrong');
    opts[q.correct].classList.add('correct');
    fb.className = 'quiz-feedback wrong-fb';
    fb.textContent = '✗ Not quite. ' + q.explanation;
  }
  document.getElementById('quizNext').disabled = false;
}

document.getElementById('quizNext').addEventListener('click', () => {
  current++;
  if (current < questions.length) {
    loadQuestion();
  } else {
    document.getElementById('quizContent').style.display = 'none';
    const result = document.getElementById('quizResult');
    result.classList.add('show');
    document.getElementById('resultScore').textContent = `${score}/${questions.length}`;
    const pct = (score / questions.length) * 100;
    document.getElementById('resultLabel').textContent =
      pct === 100 ? '🌟 Perfect! You\'re an e-waste expert!' :
      pct >= 60  ? '👍 Great job! Keep learning about e-waste.' :
                   '📚 Keep exploring — every step counts!';
  }
});

function restartQuiz() {
  current = 0; score = 0;
  document.getElementById('quizResult').classList.remove('show');
  document.getElementById('quizContent').style.display = '';
  loadQuestion();
}

loadQuestion();
</script>
</body>
</html>
