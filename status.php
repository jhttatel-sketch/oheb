<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM applications WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Application Status — CATSU</title>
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
    --radius:  10px;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--navy);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    position: relative;
    overflow-x: hidden;
}

body::before {
    content: '';
    position: fixed; inset: 0;
    background:
        radial-gradient(ellipse 60% 50% at 10% 20%, rgba(201,151,58,0.07) 0%, transparent 60%),
        radial-gradient(ellipse 50% 40% at 90% 80%, rgba(17,34,64,0.8) 0%, transparent 60%);
    pointer-events: none;
}

.ring {
    position: fixed;
    border-radius: 50%;
    border: 1px solid rgba(201,151,58,0.08);
    pointer-events: none;
}
.ring-1 { width: 480px; height: 480px; top: -140px; right: -140px; }
.ring-2 { width: 260px; height: 260px; bottom: -60px; left: -60px; border-color: rgba(201,151,58,0.05); }

/* ── Card ── */
.card {
    position: relative;
    z-index: 1;
    background: var(--navy2);
    border: 1px solid var(--border);
    border-radius: 18px;
    width: 100%;
    max-width: 500px;
    padding: 44px 40px;
    box-shadow: 0 30px 80px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.03) inset;
    animation: fadeUp 0.5s ease both;
}

@keyframes fadeUp {
    from { opacity:0; transform:translateY(20px); }
    to   { opacity:1; transform:translateY(0); }
}

/* ── Header ── */
.header {
    text-align: center;
    margin-bottom: 32px;
}

.badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(201,151,58,0.12);
    border: 1px solid rgba(201,151,58,0.3);
    color: var(--gold-lt);
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    padding: 5px 14px;
    border-radius: 50px;
    margin-bottom: 14px;
}

.badge::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--gold);
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:0.5; transform:scale(0.7); }
}

h1 {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    color: var(--cream);
    margin-bottom: 6px;
}

h1 span { color: var(--gold); }

.subtitle {
    font-size: 13px;
    color: var(--muted);
    font-weight: 300;
}

/* ── Divider ── */
.divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--border), transparent);
    margin: 24px 0;
}

/* ── Section label ── */
.section-label {
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 1.6px;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.section-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
}

/* ── Info rows ── */
.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 4px;
}

.info-item {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: var(--radius);
    padding: 12px 14px;
}

.info-item.full {
    grid-column: 1 / -1;
}

.info-label {
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 4px;
}

.info-value {
    font-size: 14px;
    font-weight: 400;
    color: var(--cream);
    line-height: 1.4;
}

/* ── Status badge ── */
.status-wrap {
    margin-top: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: var(--radius);
    padding: 14px 18px;
}

.status-label {
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--muted);
}

.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    padding: 6px 14px;
    border-radius: 50px;
}

.status-pill::before {
    content: '';
    width: 7px; height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.status-pill.pending  { background: rgba(255,159,10,0.15); color: #ffb340; border: 1px solid rgba(255,159,10,0.3); }
.status-pill.approved { background: rgba(52,199,89,0.12);  color: #5ddb8a; border: 1px solid rgba(52,199,89,0.3); }
.status-pill.rejected { background: rgba(255,69,58,0.12);  color: #ff7b74; border: 1px solid rgba(255,69,58,0.25); }

/* ── Empty state ── */
.empty {
    text-align: center;
    padding: 20px 0 10px;
}

.empty-icon {
    width: 52px; height: 52px;
    border-radius: 14px;
    background: rgba(201,151,58,0.1);
    border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 16px;
}

.empty p {
    font-size: 14px;
    color: var(--muted);
    font-weight: 300;
    margin-bottom: 4px;
}

.empty strong {
    font-size: 16px;
    color: var(--cream);
    display: block;
    margin-bottom: 8px;
    font-family: 'Playfair Display', serif;
}

.btn-apply {
    display: inline-block;
    margin-top: 14px;
    padding: 11px 24px;
    background: linear-gradient(135deg, var(--gold) 0%, #b07d22 100%);
    color: var(--navy);
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    border-radius: var(--radius);
    text-decoration: none;
    transition: opacity 0.2s, transform 0.2s;
    box-shadow: 0 4px 16px rgba(201,151,58,0.25);
}
.btn-apply:hover { opacity: 0.88; transform: translateY(-1px); }

/* ── Back link ── */
.back-link {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-top: 24px;
    text-decoration: none;
    color: var(--muted);
    font-size: 13px;
    font-weight: 400;
    transition: color 0.2s;
}
.back-link:hover { color: var(--gold-lt); }
.back-link:hover svg { transform: translateX(-3px); }
.back-link svg { transition: transform 0.2s; }

@media (max-width: 480px) {
    .card { padding: 32px 22px; }
    .info-grid { grid-template-columns: 1fr; }
    .info-item.full { grid-column: 1; }
}

</style>
</head>
<body>

<div class="ring ring-1"></div>
<div class="ring ring-2"></div>

<div class="card">

    <div class="header">
        <div class="badge">Scholarship Portal</div>
        <h1>Your <span>Application</span></h1>
        <p class="subtitle">Review your submitted details and current status.</p>
    </div>

    <?php if($result->num_rows > 0):
        $row    = $result->fetch_assoc();
        $status = $row['status'] ?? 'Pending';
        $class  = strtolower($status);
    ?>

        <p class="section-label">Personal Information</p>

        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Full Name</div>
                <div class="info-value"><?= htmlspecialchars($row['fullname']) ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Contact</div>
                <div class="info-value"><?= htmlspecialchars($row['contact']) ?></div>
            </div>
            <div class="info-item full">
                <div class="info-label">Address</div>
                <div class="info-value"><?= htmlspecialchars($row['address']) ?></div>
            </div>
        </div>

        <div class="divider"></div>
        <p class="section-label">Academic Details</p>

        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Course</div>
                <div class="info-value"><?= htmlspecialchars($row['course']) ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Year Level</div>
                <div class="info-value"><?= htmlspecialchars($row['year_level']) ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">GPA</div>
                <div class="info-value"><?= htmlspecialchars($row['gpa']) ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Family Income</div>
                <div class="info-value">₱<?= number_format($row['family_income'], 2) ?></div>
            </div>
            <div class="info-item full">
                <div class="info-label">Statement of Purpose</div>
                <div class="info-value"><?= htmlspecialchars($row['reason']) ?></div>
            </div>
        </div>

        <div class="status-wrap">
            <span class="status-label">Application Status</span>
            <span class="status-pill <?= $class ?>"><?= $status ?></span>
        </div>

    <?php else: ?>

        <div class="empty">
            <div class="empty-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#c9973a" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="12" y1="18" x2="12" y2="12"/>
                    <line x1="9" y1="15" x2="15" y2="15"/>
                </svg>
            </div>
            <strong>No Application Yet</strong>
            <p>You haven't submitted a scholarship application.</p>
            <a href="apply.php" class="btn-apply">Apply Now →</a>
        </div>

    <?php endif; ?>

    <a href="dashboard.php" class="back-link">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path d="M10 12L6 8l4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Back to Dashboard
    </a>

</div>

</body>
</html>