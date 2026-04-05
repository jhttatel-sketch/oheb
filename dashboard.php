<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — CATSU Scholarship Portal</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>

*, *::before, *::after {
    box-sizing: border-box;
    margin: 0; padding: 0;
}

:root {
    --navy:    #0a1628;
    --navy2:   #112240;
    --navy3:   #0d1d38;
    --gold:    #c9973a;
    --gold-lt: #e8b95a;
    --cream:   #f7f3ed;
    --muted:   #8a9ab5;
    --border:  rgba(201,151,58,0.25);
    --radius:  12px;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--navy);
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
}

body::before {
    content: '';
    position: fixed; inset: 0;
    background:
        radial-gradient(ellipse 55% 45% at 5% 15%, rgba(201,151,58,0.07) 0%, transparent 60%),
        radial-gradient(ellipse 45% 40% at 95% 85%, rgba(17,34,64,0.9) 0%, transparent 60%);
    pointer-events: none;
    z-index: 0;
}

.ring {
    position: fixed;
    border-radius: 50%;
    border: 1px solid rgba(201,151,58,0.07);
    pointer-events: none;
    z-index: 0;
}
.ring-1 { width: 520px; height: 520px; top: -160px; right: -160px; }
.ring-2 { width: 280px; height: 280px; bottom: -80px; left: -80px; border-color: rgba(201,151,58,0.04); }

/* ── Navbar ── */
.navbar {
    position: relative;
    z-index: 10;
    background: rgba(17,34,64,0.95);
    border-bottom: 1px solid var(--border);
    backdrop-filter: blur(12px);
    padding: 0 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 64px;
}

.nav-brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.nav-logo-mark {
    width: 34px; height: 34px;
    border-radius: 9px;
    background: linear-gradient(135deg, var(--gold) 0%, #9b6e1f 100%);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 3px 12px rgba(201,151,58,0.3);
    flex-shrink: 0;
}

.nav-logo-mark svg { width: 18px; height: 18px; }

.nav-title {
    font-family: 'Playfair Display', serif;
    font-size: 16px;
    color: var(--cream);
    letter-spacing: 1.5px;
}

.nav-sub {
    font-size: 10px;
    font-weight: 400;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--muted);
    margin-top: 1px;
}

.nav-right {
    display: flex;
    align-items: center;
    gap: 16px;
}

.nav-user {
    display: flex;
    align-items: center;
    gap: 9px;
}

.nav-avatar {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: rgba(201,151,58,0.15);
    border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold);
    font-size: 13px;
    font-weight: 600;
}

.nav-username {
    font-size: 13px;
    font-weight: 400;
    color: var(--muted);
}

.nav-divider {
    width: 1px; height: 20px;
    background: var(--border);
}

.logout-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    color: var(--muted);
    font-size: 13px;
    font-weight: 400;
    transition: color 0.2s;
    padding: 6px 0;
}
.logout-btn:hover { color: #ff7b74; }
.logout-btn svg { transition: transform 0.2s; }
.logout-btn:hover svg { transform: translateX(2px); }

/* ── Page content ── */
.page {
    position: relative;
    z-index: 1;
    max-width: 860px;
    margin: 0 auto;
    padding: 48px 24px 60px;
}

/* ── Welcome banner ── */
.welcome-card {
    background: var(--navy2);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 36px 40px;
    margin-bottom: 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.35);
    animation: fadeUp 0.5s ease both;
}

@keyframes fadeUp {
    from { opacity:0; transform:translateY(18px); }
    to   { opacity:1; transform:translateY(0); }
}

.welcome-text {}

.welcome-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(201,151,58,0.12);
    border: 1px solid rgba(201,151,58,0.3);
    color: var(--gold-lt);
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    padding: 4px 12px;
    border-radius: 50px;
    margin-bottom: 14px;
}

.welcome-badge::before {
    content: '';
    width: 5px; height: 5px;
    border-radius: 50%;
    background: var(--gold);
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:0.5; transform:scale(0.7); }
}

.welcome-card h1 {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    color: var(--cream);
    margin-bottom: 8px;
    line-height: 1.2;
}

.welcome-card h1 span { color: var(--gold); }

.welcome-card p {
    font-size: 14px;
    color: var(--muted);
    font-weight: 300;
}

.welcome-graphic {
    flex-shrink: 0;
    width: 80px; height: 80px;
    border-radius: 20px;
    background: rgba(201,151,58,0.08);
    border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
}

.welcome-graphic svg { width: 38px; height: 38px; }

/* ── Section label ── */
.section-label {
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 1.6px;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: fadeUp 0.5s 0.1s ease both;
}
.section-label::after {
    content: '';
    flex: 1; height: 1px;
    background: var(--border);
}

/* ── Feature cards ── */
.features {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    animation: fadeUp 0.5s 0.15s ease both;
}

.feature-card {
    background: var(--navy2);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 16px;
    padding: 28px 28px 24px;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    gap: 0;
    transition: border-color 0.25s, transform 0.25s, box-shadow 0.25s;
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
    position: relative;
    overflow: hidden;
}

.feature-card::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(201,151,58,0.04) 0%, transparent 60%);
    opacity: 0;
    transition: opacity 0.25s;
}

.feature-card:hover {
    border-color: var(--border);
    transform: translateY(-3px);
    box-shadow: 0 16px 48px rgba(0,0,0,0.3);
}

.feature-card:hover::after { opacity: 1; }

.feature-icon {
    width: 46px; height: 46px;
    border-radius: 12px;
    background: rgba(201,151,58,0.1);
    border: 1px solid rgba(201,151,58,0.2);
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 18px;
    transition: background 0.25s;
}

.feature-card:hover .feature-icon {
    background: rgba(201,151,58,0.18);
}

.feature-icon svg { width: 22px; height: 22px; }

.feature-card h3 {
    font-family: 'Playfair Display', serif;
    font-size: 17px;
    color: var(--cream);
    margin-bottom: 7px;
}

.feature-card p {
    font-size: 13px;
    color: var(--muted);
    font-weight: 300;
    line-height: 1.55;
    flex: 1;
}

.feature-cta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 20px;
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 0.5px;
    color: var(--gold-lt);
    transition: gap 0.2s, color 0.2s;
}

.feature-card:hover .feature-cta {
    gap: 9px;
    color: var(--gold);
}

/* ── Responsive ── */
@media (max-width: 600px) {
    .navbar { padding: 0 20px; }
    .nav-username, .nav-divider { display: none; }
    .page { padding: 28px 16px 48px; }
    .welcome-card { padding: 26px 24px; flex-direction: column; align-items: flex-start; }
    .welcome-graphic { display: none; }
    .features { grid-template-columns: 1fr; }
}

</style>
</head>
<body>

<div class="ring ring-1"></div>
<div class="ring ring-2"></div>

<!-- Navbar -->
<nav class="navbar">
    <div class="nav-brand">
        <div class="nav-logo-mark">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 3L2 8l10 5 10-5-10-5z" fill="#0a1628"/>
                <path d="M6 10.5v4.5c0 1.657 2.686 3 6 3s6-1.343 6-3V10.5" fill="#0a1628" opacity="0.7"/>
                <path d="M2 8v5" stroke="#0a1628" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>
        <div>
            <div class="nav-title">CATSU</div>
            <div class="nav-sub">Scholarship Portal</div>
        </div>
    </div>

    <div class="nav-right">
        <div class="nav-user">
            <div class="nav-avatar">
                <?php echo strtoupper(substr($_SESSION['fullname'], 0, 1)); ?>
            </div>
            <span class="nav-username"><?php echo htmlspecialchars($_SESSION['fullname']); ?></span>
        </div>
        <div class="nav-divider"></div>
        <a href="logout.php" class="logout-btn">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            Logout
        </a>
    </div>
</nav>

<!-- Page -->
<div class="page">

    <!-- Welcome -->
    <div class="welcome-card">
        <div class="welcome-text">
            <div class="welcome-badge">Student Dashboard</div>
            <h1>Welcome back, <span><?php echo htmlspecialchars($_SESSION['fullname']); ?></span></h1>
            <p>Manage your scholarship application from here.</p>
        </div>
        <div class="welcome-graphic">
            <svg viewBox="0 0 24 24" fill="none" stroke="#c9973a" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3L2 8l10 5 10-5-10-5z"/>
                <path d="M2 8v6"/><path d="M22 8v6"/>
                <path d="M6 10.5V15c0 1.657 2.686 3 6 3s6-1.343 6-3v-4.5"/>
            </svg>
        </div>
    </div>

    <p class="section-label">Quick Actions</p>

    <!-- Feature cards -->
    <div class="features">

        <a href="apply.php" class="feature-card">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#c9973a" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="12" y1="18" x2="12" y2="12"/>
                    <line x1="9" y1="15" x2="15" y2="15"/>
                </svg>
            </div>
            <h3>Apply for Scholarship</h3>
            <p>Fill out and submit your scholarship application with your academic and personal details.</p>
            <span class="feature-cta">
                Apply Now
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                    <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </a>

        <a href="status.php" class="feature-card">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#c9973a" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <h3>Application Status</h3>
            <p>Check the current status of your submitted application and review your entered details.</p>
            <span class="feature-cta">
                View Status
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                    <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </a>

    </div>

</div>

</body>
</html>