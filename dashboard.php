<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mini-Tuition | Pakistan's Safest Tutoring Marketplace</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    background: #f0f4ff;
  }

  .max-w-7xl {
    max-width: 80rem;
    margin-left: auto;
    margin-right: auto;
  }

  /* ── TOP INFO BAR ── */
  .top-bar { background: #1a1aff; }
  .top-bar-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 24px;
    color: white;
    font-size: 12px;
    gap: 16px;
    flex-wrap: wrap;
  }
  .top-bar-left { display: flex; align-items: center; gap: 24px; flex-wrap: wrap; }
  .top-bar-left span { display: flex; align-items: center; gap: 8px; }
  .top-bar-right { display: flex; align-items: center; gap: 12px; }
  .social-icon {
    width: 28px; height: 28px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: white; text-decoration: none; font-size: 12px;
    transition: background 0.2s;
  }
  .social-icon:hover { background: rgba(255,255,255,0.3); }

  /* ── NAV ── */
  .nav-bar {
    background: #2e2eff;
    position: sticky;
    top: 0;
    z-index: 50;
    box-shadow: 0 4px 16px rgba(0,0,0,0.18);
  }
  .nav-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 24px;
  }
  .logo { display: flex; align-items: center; gap: 12px; }
  .logo-icon {
    width: 40px; height: 40px;
    background: white; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.12); flex-shrink: 0;
  }
  .logo-icon span { color: #1d4ed8; font-weight: 900; font-size: 13px; }
  .logo-text { display: flex; flex-direction: column; }
  .logo-name { color: white; font-weight: 700; font-size: 18px; line-height: 1.2; }
  .logo-tagline { color: #bfdbfe; font-size: 11px; }
  .nav-links { display: flex; align-items: center; gap: 28px; }
  @media (max-width: 768px) { .nav-links { display: none; } }

  /* ── NAV ITEM WITH DROPDOWN ── */
  .nav-item {
    position: relative;
  }
  .nav-link {
    color: rgba(255,255,255,0.88);
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    padding: 4px 2px;
    transition: color 0.15s;
    cursor: pointer;
    background: none;
    border: none;
    font-family: inherit;
    display: inline-block;
  }
  .nav-link:hover { color: white; }

  /* Generic nav dropdown */
  .nav-dropdown {
    position: absolute;
    top: calc(100% + 14px);
    left: 50%;
    transform: translateX(-50%);
    background: white;
    border-radius: 16px;
    box-shadow: 0 16px 48px rgba(0,0,0,0.18);
    padding: 24px;
    min-width: 300px;
    max-width: 360px;
    z-index: 200;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.18s ease;
  }
  .nav-dropdown::before {
    content: '';
    position: absolute;
    top: -8px;
    left: 50%;
    transform: translateX(-50%);
    border-width: 0 8px 8px 8px;
    border-style: solid;
    border-color: transparent transparent white transparent;
  }
  .nav-item:hover .nav-dropdown,
  .nav-dropdown:hover {
    opacity: 1;
    pointer-events: auto;
  }

  /* Home dropdown */
  .home-dropdown { min-width: 340px; }
  .home-dropdown h3 {
    color: #2e2eff;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .home-dropdown p {
    color: #374151;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 10px;
  }
  .home-detail-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 7px;
    margin-top: 10px;
  }
  .home-detail-list li {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    font-size: 13px;
    color: #374151;
    line-height: 1.5;
  }
  .home-detail-list li span.bullet { color: #2e2eff; font-weight: 700; flex-shrink: 0; margin-top: 1px; }

  /* Student / Tutor dropdown */
  .role-dropdown h3 {
    color: #2e2eff;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .step-list { list-style: none; display: flex; flex-direction: column; gap: 10px; }
  .step-list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 13px;
    color: #374151;
    line-height: 1.5;
  }
  .step-num {
    width: 22px; height: 22px;
    background: #2e2eff;
    color: white;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px;
    font-weight: 700;
    flex-shrink: 0;
    margin-top: 1px;
  }

  /* Official dropdown */
  .official-dropdown {
    min-width: 180px;
    padding: 12px 0;
  }
  .official-dropdown ul {
    list-style: none;
  }
  .official-dropdown ul li a {
    display: block;
    padding: 10px 20px;
    color: #374151;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: background 0.15s, color 0.15s;
  }
  .official-dropdown ul li a:hover {
    background: #eef2ff;
    color: #2e2eff;
  }

  /* Contact dropdown */
  .contact-dropdown { min-width: 320px; }
  .contact-dropdown h3 {
    color: #2e2eff;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .contact-info p {
    font-size: 13px;
    color: #374151;
    line-height: 1.6;
    margin-bottom: 6px;
  }
  .contact-info a { color: #2e2eff; text-decoration: none; font-weight: 500; }
  .contact-info a:hover { text-decoration: underline; }
  .contact-badge {
    margin-top: 14px;
    background: #eef2ff;
    border-radius: 10px;
    padding: 12px 14px;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .contact-badge .avatar {
    width: 36px; height: 36px;
    background: #2e2eff;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 14px;
    flex-shrink: 0;
  }
  .contact-badge .cb-name { font-weight: 700; font-size: 14px; color: #1e1b4b; }
  .contact-badge .cb-role { font-size: 12px; color: #6b7280; }

  /* ── LOGIN DROPDOWN ── */
  .login-dropdown { position: relative; }
  .btn-login {
    background: white;
    color: #2e2eff;
    border-radius: 50px;
    padding: 9px 22px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    border: none;
    font-family: inherit;
    transition: background 0.2s;
  }
  .btn-login:hover { background: #eef2ff; }
  .dropdown-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 8px);
    background: white;
    border-radius: 14px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.18);
    overflow: hidden;
    min-width: 200px;
    z-index: 100;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.18s ease;
  }
  .dropdown-menu.open {
    opacity: 1;
    pointer-events: auto;
  }
  .dropdown-menu a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 18px;
    color: #374151;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: background 0.15s;
    border-bottom: 1px solid #f3f4f6;
  }
  .dropdown-menu a:last-child { border-bottom: none; }
  .dropdown-menu a:hover { background: #eef2ff; color: #2e2eff; }

  /* ── HERO ── */
  .hero-section {
    position: relative;
    background: url('https://images.unsplash.com/photo-1571260899304-425eee4c7efc?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
    min-height: calc(100vh - 96px);
    display: flex;
    align-items: center;
  }
  .hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to right, rgba(10,10,80,0.82) 50%, rgba(10,10,80,0.35) 100%);
  }
  .hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    padding: 64px 24px;
  }
  .hero-flex {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    gap: 48px;
    flex-wrap: wrap;
  }
  @media (max-width: 1024px) {
    .hero-flex { flex-direction: column; align-items: flex-start; }
    .hero-right { align-items: flex-start !important; width: 100%; }
  }
  .hero-left { flex: 1; max-width: 640px; }
  .feature-chips { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
  .feature-chip {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.25);
    color: white;
    border-radius: 50px;
    padding: 7px 18px;
    font-size: 13px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .hero-h1 {
    color: white;
    font-weight: 900;
    line-height: 1.15;
    font-size: clamp(2.4rem, 5vw, 3.8rem);
    margin: 0;
  }
  .hero-h1 .accent {
    color: #7dd3fc;
    text-decoration: underline;
    text-underline-offset: 6px;
  }
  .hero-desc {
    color: #bfdbfe;
    margin-top: 20px;
    font-size: 16px;
    line-height: 1.65;
    max-width: 480px;
  }
  .hero-ctas {
    display: flex; flex-wrap: wrap; gap: 16px;
    align-items: center; margin-top: 32px;
  }
  .btn-primary {
    background: #2e2eff; color: white;
    padding: 14px 32px; border-radius: 50px;
    font-weight: 600; font-size: 15px;
    display: inline-block;
    transition: background 0.2s, transform 0.2s;
    text-decoration: none;
  }
  .btn-primary:hover { background: #1a1aff; transform: translateY(-2px); }
  .btn-outline {
    color: white;
    border: 2px solid rgba(255,255,255,0.5);
    border-radius: 50px; padding: 12px 28px;
    font-weight: 600; font-size: 15px;
    text-decoration: none; display: inline-block;
    transition: border-color 0.2s;
  }
  .btn-outline:hover { border-color: white; }
  .trust-badges {
    margin-top: 40px; display: flex; flex-wrap: wrap; gap: 24px; align-items: center;
  }
  .trust-item { display: flex; align-items: center; gap: 8px; color: #bfdbfe; font-size: 14px; }
  .trust-check { color: #4ade80; font-size: 18px; }

  .hero-right {
    display: flex; flex-direction: column; gap: 20px; align-items: flex-end;
  }
  .stat-card {
    background: white; border-radius: 14px; padding: 18px 22px;
    display: flex; align-items: center; gap: 14px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.12); min-width: 200px;
  }
  .stat-icon {
    width: 44px; height: 44px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
  }
  .stat-number-blue { font-weight: 900; font-size: 24px; color: #2e2eff; }
  .stat-number-green { font-weight: 900; font-size: 24px; color: #16a34a; }
  .stat-label { color: #6b7280; font-size: 14px; font-weight: 500; }
  .role-card {
    text-decoration: none;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.25);
    border-radius: 14px; padding: 14px 22px;
    display: flex; align-items: center; gap: 14px;
    min-width: 220px; transition: background 0.2s;
  }
  .role-card:hover { background: rgba(255,255,255,0.2); }
  .role-emoji { font-size: 28px; }
  .role-title { color: white; font-weight: 700; font-size: 16px; }
  .role-sub { color: rgba(255,255,255,0.65); font-size: 12px; }

  /* ── BOTTOM FEATURES STRIP ── */
  .features-strip { background: #1e1eb8; padding: 14px 24px; }
  .features-strip-inner {
    display: flex; flex-wrap: wrap;
    align-items: center; justify-content: center; gap: 32px;
  }
  .feature-item {
    display: flex; align-items: center; gap: 12px;
    color: white; font-size: 14px; font-weight: 500;
  }
  .feature-item .icon { font-size: 20px; }
  .strip-divider { width: 1px; height: 20px; background: rgba(255,255,255,0.25); }
  @media (max-width: 640px) { .strip-divider { display: none; } }

  /* ── TUTOR SECTION with continuous scrolling background ── */
  .tutor-section {
    padding: 64px 24px;
    background-color: white;
    position: relative;
    overflow: hidden;
  }

  /* Continuous scrolling SVG background for both tutor + review sections */
  .tutor-section::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120'%3E%3Ccircle cx='60' cy='60' r='50' fill='none' stroke='%232e2eff' stroke-width='0.6' opacity='0.07'/%3E%3Ccircle cx='60' cy='60' r='30' fill='none' stroke='%232e2eff' stroke-width='0.6' opacity='0.07'/%3E%3Ccircle cx='0' cy='0' r='50' fill='none' stroke='%232e2eff' stroke-width='0.6' opacity='0.07'/%3E%3Ccircle cx='120' cy='0' r='50' fill='none' stroke='%232e2eff' stroke-width='0.6' opacity='0.07'/%3E%3Ccircle cx='0' cy='120' r='50' fill='none' stroke='%232e2eff' stroke-width='0.6' opacity='0.07'/%3E%3Ccircle cx='120' cy='120' r='50' fill='none' stroke='%232e2eff' stroke-width='0.6' opacity='0.07'/%3E%3C/svg%3E");
    background-size: 120px 120px;
    background-repeat: repeat;
    animation: bgScroll 18s linear infinite;
    pointer-events: none;
    z-index: 0;
  }

  @keyframes bgScroll {
    from { background-position: 0 0; }
    to   { background-position: 120px 120px; }
  }

  /* Ensure all content inside tutor-section sits above the background */
  .tutor-section > * {
    position: relative;
    z-index: 1;
  }

  .section-title {
    text-align: center;
    font-size: 2rem;
    font-weight: 800;
    color: #1e1b4b;
    margin-bottom: 8px;
  }
  .section-sub {
    text-align: center;
    color: #6b7280;
    font-size: 15px;
    margin-bottom: 48px;
  }

  /* Tutor Card */
  .tutor-card {
    max-width: 820px;
    margin: 0 auto;
    background: linear-gradient(135deg, #f0f4ff 0%, #eef2ff 100%);
    border: 2px solid #c7d2fe;
    border-radius: 24px;
    padding: 36px 40px;
    display: flex;
    gap: 36px;
    align-items: flex-start;
    flex-wrap: wrap;
    position: relative;
    overflow: hidden;
  }
  .tutor-card::before {
    content: '⭐ HIGHEST RATED';
    position: absolute;
    top: 20px; right: -32px;
    background: #f59e0b;
    color: white;
    font-size: 11px;
    font-weight: 700;
    padding: 6px 48px;
    transform: rotate(40deg);
    letter-spacing: 0.5px;
  }
  .tutor-avatar {
    width: 110px; height: 110px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2e2eff, #7c3aed);
    display: flex; align-items: center; justify-content: center;
    font-size: 42px;
    flex-shrink: 0;
    box-shadow: 0 8px 24px rgba(46,46,255,0.3);
    border: 4px solid white;
  }
  .tutor-info { flex: 1; }
  .tutor-name {
    font-size: 1.6rem;
    font-weight: 800;
    color: #1e1b4b;
    margin-bottom: 4px;
  }
  .tutor-title {
    color: #2e2eff;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 14px;
  }
  .tutor-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 16px;
  }
  .tutor-tag {
    background: white;
    border: 1px solid #c7d2fe;
    border-radius: 50px;
    padding: 5px 14px;
    font-size: 12px;
    color: #374151;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 5px;
  }
  .tutor-stars {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 10px;
  }
  .stars { color: #f59e0b; font-size: 20px; letter-spacing: 2px; }
  .rating-text { font-weight: 700; color: #1e1b4b; font-size: 15px; }

  /* Reviews */
  .reviews-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 18px;
    max-width: 820px;
    margin: 36px auto 0;
  }
  .review-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    border: 1px solid #e0e7ff;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
  }
  .review-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 10px;
  }
  .review-avatar {
    width: 38px; height: 38px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 15px; color: white;
    flex-shrink: 0;
  }
  .review-name { font-weight: 700; font-size: 14px; color: #1e1b4b; }
  .review-stars { color: #f59e0b; font-size: 13px; }
  .review-text { font-size: 13px; color: #4b5563; line-height: 1.6; }

  /* ── LOWER EDUCATION PICTURE SECTION ── */
  .lower-education-banner {
    position: relative;
    background: url('https://thumbs.dreamstime.com/b/education-concept-school-supplies-blank-notebook-wooden-background-copy-space-back-to-school-composition-154942071.jpg') center/cover no-repeat;
    min-height: 280px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 48px 24px;
  }
  .lower-banner-overlay {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.65);
    z-index: 1;
  }
  .lower-banner-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
  }
  .lower-banner-title {
    font-size: 1.8rem;
    font-weight: 800;
    margin-bottom: 12px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
  }
  .lower-banner-desc {
    font-size: 15px;
    max-width: 600px;
    margin: 0 auto;
    color: #e2e8f0;
    line-height: 1.6;
    text-shadow: 0 1px 3px rgba(0,0,0,0.3);
  }
</style>
</head>

<body>

<!-- TOP INFO BAR -->
<div class="top-bar">
  <div class="max-w-7xl top-bar-inner">
    <div class="top-bar-left">
      <span>📞 <span>+92 300 1234567</span></span>
      <span>✉️ <span>hello@minituition.pk</span></span>
      <span>🕐 <span>Mon to Sat Open: 9am – 6pm</span></span>
    </div>
    <div class="top-bar-right">
      <a href="#" class="social-icon">f</a>
      <a href="#" class="social-icon">𝕏</a>
      <a href="#" class="social-icon">📷</a>
      <a href="#" class="social-icon">in</a>
    </div>
  </div>
</div>

<!-- MAIN NAV -->
<nav class="nav-bar">
  <div class="max-w-7xl nav-inner">

    <!-- LOGO -->
    <div class="logo">
      <div class="logo-icon"><span>MT</span></div>
      <div class="logo-text">
        <span class="logo-name">Mini-Tuition</span>
        <span class="logo-tagline">Learn Safely. Grow Smartly.</span>
      </div>
    </div>

    <!-- NAV LINKS -->
    <div class="nav-links">

      <div class="nav-item">
        <a href="#" class="nav-link">Home</a>
        <div class="nav-dropdown home-dropdown">
          <h3>🏠 About Mini-Tuition</h3>
          <p>Mini-Tuition is Pakistan's safest and most trusted tutoring marketplace, connecting students with verified, background-checked tutors across the country.</p>
          <ul class="home-detail-list">
            <li><span class="bullet">✦</span> <span><strong>Founded with a mission</strong> to make quality education accessible and safe for every student in Pakistan.</span></li>
            <li><span class="bullet">✦</span> <span><strong>Verified tutors only</strong> — every tutor goes through identity and background checks before joining.</span></li>
            <li><span class="bullet">✦</span> <span><strong>Online &amp; home tuition</strong> — flexible modes to suit every student's schedule and comfort.</span></li>
            <li><span class="bullet">✦</span> <span><strong>Nationwide coverage</strong> — tutors and students from Karachi, Lahore, Islamabad and beyond.</span></li>
            <li><span class="bullet">✦</span> <span><strong>Real student reviews</strong> — transparent ratings so you always know what you're getting.</span></li>
            <li><span class="bullet">✦</span> <span><strong>Zero registration fee</strong> — signing up as a student or tutor is completely free.</span></li>
          </ul>
        </div>
      </div>

      <div class="nav-item">
        <a href="register-student.php" class="nav-link">For Students</a>
        <div class="nav-dropdown role-dropdown">
          <h3>🎓 How Students Get Started</h3>
          <ul class="step-list">
            <li><span class="step-num">1</span> <span>Go to <strong>Student Register</strong> from the Login menu and create your free account.</span></li>
            <li><span class="step-num">2</span> <span>Log in using your email and password via <strong>Student Login</strong>.</span></li>
            <li><span class="step-num">3</span> <span>Browse verified tutors by subject, city, or availability on your dashboard.</span></li>
            <li><span class="step-num">4</span> <span>View tutor profiles, read real student reviews and check ratings.</span></li>
            <li><span class="step-num">5</span> <span>Send a booking request to your preferred tutor directly from their profile.</span></li>
            <li><span class="step-num">6</span> <span>Confirm your session, complete secure payment, and start learning!</span></li>
            <li><span class="step-num">7</span> <span>After your session, leave a review to help other students find the best tutors.</span></li>
          </ul>
        </div>
      </div>

      <div class="nav-item">
        <a href="register.php" class="nav-link">For Tutors</a>
        <div class="nav-dropdown role-dropdown">
          <h3>👨‍🏫 How Tutors Get Started</h3>
          <ul class="step-list">
            <li><span class="step-num">1</span> <span>Click <strong>Tutor Register</strong> from the Login menu and fill in your details — it's free!</span></li>
            <li><span class="step-num">2</span> <span>Submit your qualifications, subject expertise and availability for verification.</span></li>
            <li><span class="step-num">3</span> <span>Our team reviews your profile — once verified, your badge goes live.</span></li>
            <li><span class="step-num">4</span> <span>Log in via <strong>Tutor Login</strong> to access your personalized dashboard.</span></li>
            <li><span class="step-num">5</span> <span>Receive student booking requests and accept sessions that suit your schedule.</span></li>
            <li><span class="step-num">6</span> <span>Conduct sessions online or at the student's location as agreed.</span></li>
            <li><span class="step-num">7</span> <span>Earn payments securely through our protected payment system and grow your reputation with reviews.</span></li>
          </ul>
        </div>
      </div>

      <div class="nav-item">
        <button class="nav-link">Official</button>
        <div class="nav-dropdown official-dropdown">
          <ul>
            <li><a href="adminlogin.php">Admin</a></li>
            <li><a href="atlogin.php">Attandant</a></li>
          </ul>
        </div>
      </div>

      <div class="nav-item">
        <a href="#" class="nav-link">Contact</a>
        <div class="nav-dropdown contact-dropdown">
          <h3>📬 About This Project</h3>
          <div class="contact-info">
            <p>This platform is a student project developed at the <strong>University of Lahore</strong>, Raiwind Road, Lahore, Pakistan.</p>
            <p style="margin-top:8px;">For any queries, collaborations, or feedback, feel free to reach out:</p>
            <p style="margin-top:8px;">📧 Email: <a href="mailto:mohsinfazal@gmail.com">mohsinfazal@gmail.com</a></p>
            <p style="margin-top:4px;">🏛️ University of Lahore, Raiwind Road, Lahore, Pakistan</p>
          </div>
          <div class="contact-badge">
            <div class="avatar">MF</div>
            <div>
              <div class="cb-name">Mohsin Fazal</div>
              <div class="cb-role">Software Engineer · Project Developer</div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <div class="login-dropdown" id="loginDropdown">
      <button class="btn-login" id="loginBtn">Login / Register</button>
      <div class="dropdown-menu" id="loginMenu">
        <a href="student-login.php">🎓 Student Login</a>
        <a href="login.php">👨‍🏫 Tutor Login</a>
        <a href="register-student.php">📝 Student Register</a>
        <a href="register.php">✏️ Tutor Register</a>
      </div>
    </div>

  </div>
</nav>

<!-- HERO SECTION -->
<section class="hero-section">
  <div class="hero-overlay"></div>
  <div class="hero-content max-w-7xl">
    <div class="hero-flex">
      <div class="hero-left">
        <div class="feature-chips">
          <span class="feature-chip">🔒 Verified Tutors</span>
          <span class="feature-chip">⭐ Real Reviews</span>
          <span class="feature-chip">💳 Secure Payments</span>
        </div>
        <h1 class="hero-h1">
          We Provide the Best<br>
          <span class="accent">Education Services</span><br>
          <span>for You</span>
        </h1>
        <p class="hero-desc">
          Connect with verified, background-checked tutors for online and home tuition.
          Safe, affordable, and built for students across Pakistan.
        </p>
        <div class="hero-ctas">
          <a href="register-student.php" class="btn-primary">Explore Tutors</a>
          <a href="register.php" class="btn-outline">Become a Tutor</a>
        </div>
        <div class="trust-badges">
          <div class="trust-item"><span class="trust-check">✓</span> No registration fee</div>
          <div class="trust-item"><span class="trust-check">✓</span> 100% safe &amp; secure</div>
          <div class="trust-item"><span class="trust-check">✓</span> Available nationwide</div>
        </div>
      </div>

      <div class="hero-right">
        <div class="stat-card">
          <div class="stat-icon" style="background:#eef2ff;">🎓</div>
          <div>
            <div class="stat-number-blue">7,500+</div>
            <div class="stat-label">Active Students</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon" style="background:#f0fdf4;">📚</div>
          <div>
            <div class="stat-number-green">1,200+</div>
            <div class="stat-label">Verified Tutors</div>
          </div>
        </div>
        <a href="register-student.php" class="role-card">
          <span class="role-emoji">🎓</span>
          <div>
            <div class="role-title">I'm a Student</div>
            <div class="role-sub">Find &amp; book tutors →</div>
          </div>
        </a>
        <a href="register.php" class="role-card">
          <span class="role-emoji">👨‍🏫</span>
          <div>
            <div class="role-title">I'm a Tutor</div>
            <div class="role-sub">Teach &amp; earn online →</div>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- BOTTOM FEATURES STRIP -->
<div class="features-strip">
  <div class="max-w-7xl features-strip-inner">
    <div class="feature-item"><span class="icon">🔒</span> Verified Tutors</div>
    <div class="strip-divider"></div>
    <div class="feature-item"><span class="icon">📍</span> Safe Learning System</div>
    <div class="strip-divider"></div>
    <div class="feature-item"><span class="icon">⭐</span> Real Reviews</div>
    <div class="strip-divider"></div>
    <div class="feature-item"><span class="icon">💳</span> Secure Payments</div>
  </div>
</div>

<!-- Highest Rated Tutor + Reviews — single section with continuous scrolling background -->
<section class="tutor-section">
  <div class="max-w-7xl">
    <h2 class="section-title">⭐ Highest Rated Tutor</h2>
    <p class="section-sub">Meet our top-rated tutor, loved by students across Pakistan</p>

    <!-- TUTOR CARD -->
    <div class="tutor-card">
      <div class="tutor-avatar">👩‍🏫</div>
      <div class="tutor-info">
        <div class="tutor-name">Mam Sadaf Batool</div>
        <div class="tutor-title">Computer Science Tutor · Karachi</div>
        <div class="tutor-stars">
          <span class="stars">★★★★★</span>
          <span class="rating-text">5.0</span>
          <span style="color:#6b7280;font-size:13px;">(4 reviews)</span>
        </div>
        <div class="tutor-meta">
          <span class="tutor-tag">🎓 BSc Computer Science</span>
          <span class="tutor-tag">📅 2 Years Experience</span>
          <span class="tutor-tag">📚 Subject: Computer Science</span>
          <span class="tutor-tag">📍 Karachi</span>
          <span class="tutor-tag">💻 Online &amp; Home</span>
        </div>
        <p style="font-size:13px;color:#4b5563;line-height:1.6;max-width:500px;">
          Mam Sadaf Batool is a dedicated Computer Science tutor based in Karachi with 2 years of hands-on teaching experience. Known for her clear explanations and patient teaching style, she helps students grasp complex programming and CS concepts with ease.
        </p>
      </div>
    </div>

    <!-- STUDENT REVIEWS -->
    <div class="reviews-grid">

      <div class="review-card">
        <div class="review-header">
          <div class="review-avatar" style="background:#2e2eff;">AF</div>
          <div>
            <div class="review-name">Ahsan Fazal</div>
            <div class="review-stars">★★★★★</div>
          </div>
        </div>
        <p class="review-text">
          "Mam Sadaf is an absolutely exceptional teacher! Her way of explaining data structures and algorithms made everything click for me. I used to struggle with recursion but after just two sessions with her, it became crystal clear. Highly recommend her to any CS student!"
        </p>
      </div>

      <div class="review-card">
        <div class="review-header">
          <div class="review-avatar" style="background:#7c3aed;">ZA</div>
          <div>
            <div class="review-name">Zain Ashraf</div>
            <div class="review-stars">★★★★★</div>
          </div>
        </div>
        <p class="review-text">
          "I was preparing for my university exams and Mam Sadaf helped me cover the entire syllabus in just a few weeks. Her notes are incredibly well-organized and she always makes sure you understand before moving on. Best tutor I've ever had, without any doubt!"
        </p>
      </div>

      <div class="review-card">
        <div class="review-header">
          <div class="review-avatar" style="background:#059669;">AA</div>
          <div>
            <div class="review-name">Ali Akmal</div>
            <div class="review-stars">★★★★★</div>
          </div>
        </div>
        <p class="review-text">
          "What sets Mam Sadaf apart is her patience and genuine passion for teaching. She never makes you feel bad for asking questions and always finds a new way to explain something if you don't get it the first time. My grades improved dramatically after studying with her!"
        </p>
      </div>

      <div class="review-card">
        <div class="review-header">
          <div class="review-avatar" style="background:#d97706;">MA</div>
          <div>
            <div class="review-name">Muhammad Adeel</div>
            <div class="review-stars">★★★★★</div>
          </div>
        </div>
        <p class="review-text">
          "I found Mam Sadaf on Mini-Tuition and it was the best decision I made this year. She taught me OOP, databases and web development concepts so thoroughly. She's not just a tutor — she's a mentor who truly cares about your success. 100% worth every rupee!"
        </p>
      </div>

    </div>
  </div>
</section>

<!-- LOWER EDUCATION PICTURE SECTION -->
<section class="lower-education-banner">
  <div class="lower-banner-overlay"></div>
  <div class="lower-banner-content max-w-7xl">
    <h3 class="lower-banner-title">Empowering Smart Learning Across Generations</h3>
    <p class="lower-banner-desc">Unlock your academic potential with personalized guidance tailored to your learning style. Discover expert instructors across various disciplines and pave your path towards structural knowledge development.</p>
  </div>
</section>

<script>
  const loginDropdown = document.getElementById('loginDropdown');
  const loginMenu = document.getElementById('loginMenu');
  let closeTimer = null;

  function openMenu() {
    clearTimeout(closeTimer);
    loginMenu.classList.add('open');
  }

  function scheduleClose() {
    closeTimer = setTimeout(() => {
      loginMenu.classList.remove('open');
    }, 2000);
  }

  loginDropdown.addEventListener('mouseenter', openMenu);
  loginDropdown.addEventListener('mouseleave', scheduleClose);
  loginMenu.addEventListener('mouseenter', openMenu);
  loginMenu.addEventListener('mouseleave', scheduleClose);
</script>

</body>
</html>