<?php
session_start();
include "db.php";

// OPTIONAL: protect admin
// if(!isset($_SESSION['admin'])){
//     header("Location: login.php");
//     exit();
// }

// LOGOUT
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: login.php");
    exit();
}

// HANDLE ACTIONS
if(isset($_GET['action']) && isset($_GET['id'])){
    $id     = intval($_GET['id']);
    $action = $_GET['action'];

    if($action == "approve"){
        $stmt = $conn->prepare("UPDATE applications SET status='Approved' WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    if($action == "reject"){
        $stmt = $conn->prepare("UPDATE applications SET status='Rejected' WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    if($action == "delete"){
        $stmt = $conn->prepare("DELETE FROM applications WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: admin.php");
    exit();
}

// FETCH DATA
$sql = "SELECT applications.*, users.email 
        FROM applications 
        JOIN users ON applications.user_id = users.id 
        ORDER BY applications.id DESC";

$result = $conn->query($sql);

$total=0; $approved=0; $pending=0; $rejected=0; $rows=[];
if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $rows[] = $row;
        $total++;
        $s = strtolower($row['status'] ?? 'pending');
        if($s=='approved')      $approved++;
        elseif($s=='rejected')  $rejected++;
        else                    $pending++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel — CATSU</title>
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
    position: relative;
    overflow-x: hidden;
}

body::before {
    content: '';
    position: fixed; inset: 0;
    background:
        radial-gradient(ellipse 55% 40% at 5% 10%, rgba(201,151,58,0.06) 0%, transparent 60%),
        radial-gradient(ellipse 40% 35% at 95% 90%, rgba(17,34,64,0.9) 0%, transparent 60%);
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
.ring-1 { width: 520px; height: 520px; top: -180px; right: -180px; }
.ring-2 { width: 280px; height: 280px; bottom: -90px; left: -90px; border-color: rgba(201,151,58,0.04); }

/* ── Navbar ── */
.navbar {
    position: relative;
    z-index: 10;
    background: rgba(17,34,64,0.95);
    border-bottom: 1px solid var(--border);
    backdrop-filter: blur(12px);
    padding: 0 36px;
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
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--muted);
    margin-top: 1px;
}

.nav-right {
    display: flex;
    align-items: center;
    gap: 14px;
}

.admin-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(201,151,58,0.12);
    border: 1px solid rgba(201,151,58,0.3);
    color: var(--gold-lt);
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    padding: 4px 12px;
    border-radius: 50px;
}
.admin-tag::before {
    content:'';
    width:5px; height:5px;
    border-radius:50%;
    background: var(--gold);
    animation: pulse 2s ease-in-out infinite;
}
@keyframes pulse {
    0%,100%{ opacity:1; transform:scale(1); }
    50%    { opacity:0.5; transform:scale(0.7); }
}

.nav-divider { width:1px; height:20px; background: var(--border); }

.logout-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    color: var(--muted);
    font-size: 13px;
    transition: color 0.2s;
}
.logout-btn:hover { color: #ff7b74; }
.logout-btn svg { transition: transform 0.2s; }
.logout-btn:hover svg { transform: translateX(2px); }

/* ── Page ── */
.page {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 28px 60px;
}

/* ── Page heading ── */
.page-heading {
    margin-bottom: 28px;
    animation: fadeUp 0.45s ease both;
}
.page-heading h1 {
    font-family: 'Playfair Display', serif;
    font-size: 24px;
    color: var(--cream);
    margin-bottom: 4px;
}
.page-heading h1 span { color: var(--gold); }
.page-heading p {
    font-size: 13px;
    color: var(--muted);
    font-weight: 300;
}

@keyframes fadeUp {
    from { opacity:0; transform:translateY(14px); }
    to   { opacity:1; transform:translateY(0); }
}

/* ── Stat cards ── */
.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 28px;
    animation: fadeUp 0.45s 0.05s ease both;
}

.stat-card {
    background: var(--navy2);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 14px;
    padding: 20px 22px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    transition: border-color 0.2s, transform 0.2s;
}
.stat-card:hover { border-color: var(--border); transform: translateY(-2px); }

.stat-icon {
    width: 42px; height: 42px;
    border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.stat-icon.total    { background: rgba(201,151,58,0.12); }
.stat-icon.approved { background: rgba(52,199,89,0.12); }
.stat-icon.pending  { background: rgba(255,159,10,0.12); }
.stat-icon.rejected { background: rgba(255,69,58,0.12); }

.stat-info {}
.stat-value {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    color: var(--cream);
    line-height: 1;
    margin-bottom: 3px;
}
.stat-label {
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: var(--muted);
}

/* ── Table card ── */
.table-card {
    background: var(--navy2);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(0,0,0,0.25);
    animation: fadeUp 0.45s 0.1s ease both;
}

.table-header {
    padding: 18px 24px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.table-title {
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    color: var(--gold);
    display: flex;
    align-items: center;
    gap: 8px;
}
.table-title::before {
    content: '';
    width: 3px; height: 14px;
    background: var(--gold);
    border-radius: 2px;
}

.table-count {
    font-size: 12px;
    color: var(--muted);
    font-weight: 300;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead th {
    padding: 12px 16px;
    background: rgba(255,255,255,0.03);
    border-bottom: 1px solid rgba(255,255,255,0.06);
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--muted);
    text-align: left;
    white-space: nowrap;
}

tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.04);
    transition: background 0.15s;
}
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: rgba(255,255,255,0.02); }

tbody td {
    padding: 13px 16px;
    font-size: 13px;
    color: var(--cream);
    font-weight: 300;
    white-space: nowrap;
}

.td-id {
    color: var(--muted);
    font-size: 12px;
    font-family: monospace;
}

.td-name { font-weight: 500; }

.td-email { color: var(--muted); font-size: 12px; }

/* ── Status pill ── */
.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.6px;
    padding: 4px 10px;
    border-radius: 50px;
}
.status-pill::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    background: currentColor;
}
.status-pill.pending  { background: rgba(255,159,10,0.15);  color: #ffb340; border: 1px solid rgba(255,159,10,0.3); }
.status-pill.approved { background: rgba(52,199,89,0.12);   color: #5ddb8a; border: 1px solid rgba(52,199,89,0.3); }
.status-pill.rejected { background: rgba(255,69,58,0.12);   color: #ff7b74; border: 1px solid rgba(255,69,58,0.25); }

/* ── Action buttons ── */
.actions {
    display: flex;
    gap: 6px;
    align-items: center;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 6px;
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    font-weight: 500;
    text-decoration: none;
    border: 1px solid transparent;
    transition: opacity 0.2s, transform 0.15s;
    white-space: nowrap;
    cursor: pointer;
}
.btn-action:hover { opacity: 0.82; transform: translateY(-1px); }

.btn-approve { background: rgba(52,199,89,0.15);  color: #5ddb8a; border-color: rgba(52,199,89,0.3); }
.btn-reject  { background: rgba(255,159,10,0.15); color: #ffb340; border-color: rgba(255,159,10,0.3); }
.btn-delete  { background: rgba(255,69,58,0.12);  color: #ff7b74; border-color: rgba(255,69,58,0.25); }

/* ── Empty state ── */
.empty-row td {
    text-align: center;
    padding: 48px 16px;
    color: var(--muted);
    font-size: 13px;
    font-weight: 300;
}

@media (max-width: 768px) {
    .stats { grid-template-columns: repeat(2, 1fr); }
    .navbar { padding: 0 18px; }
    .page { padding: 28px 16px 48px; }
    .nav-sub, .nav-divider, .admin-tag { display: none; }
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
        <span class="admin-tag">Admin Panel</span>
        <div class="nav-divider"></div>
        <a href="?logout=true" class="logout-btn"
           onclick="return confirm('Log out of admin panel?')">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            Logout
        </a>
    </div>
</nav>

<!-- Page -->
<div class="page">

    <div class="page-heading">
        <h1>Applications <span>Overview</span></h1>
        <p>Review, approve, or reject student scholarship applications.</p>
    </div>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-icon total">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c9973a" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?= $total ?></div>
                <div class="stat-label">Total</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon approved">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#5ddb8a" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?= $approved ?></div>
                <div class="stat-label">Approved</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon pending">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffb340" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?= $pending ?></div>
                <div class="stat-label">Pending</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon rejected">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ff7b74" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="15" y1="9" x2="9" y2="15"/>
                    <line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?= $rejected ?></div>
                <div class="stat-label">Rejected</div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-card">
        <div class="table-header">
            <span class="table-title">All Applications</span>
            <span class="table-count"><?= $total ?> record<?= $total != 1 ? 's' : '' ?></span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>GPA</th>
                        <th>Contact</th>
                        <th>Income</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(count($rows) === 0): ?>
                    <tr class="empty-row">
                        <td colspan="10">No applications submitted yet.</td>
                    </tr>
                <?php else: foreach($rows as $row):
                    $status = strtolower($row['status'] ?? 'pending');
                ?>
                    <tr>
                        <td class="td-id">#<?= $row['id'] ?></td>
                        <td class="td-name"><?= htmlspecialchars($row['fullname']) ?></td>
                        <td class="td-email"><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['course']) ?></td>
                        <td><?= htmlspecialchars($row['year_level']) ?></td>
                        <td><?= htmlspecialchars($row['gpa']) ?></td>
                        <td><?= htmlspecialchars($row['contact']) ?></td>
                        <td>₱<?= number_format($row['family_income'], 0) ?></td>
                        <td>
                            <span class="status-pill <?= $status ?>"><?= ucfirst($status) ?></span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="?action=approve&id=<?= $row['id'] ?>" class="btn-action btn-approve">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                    Approve
                                </a>
                                <a href="?action=reject&id=<?= $row['id'] ?>" class="btn-action btn-reject">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    Reject
                                </a>
                                <a href="?action=delete&id=<?= $row['id'] ?>" class="btn-action btn-delete"
                                   onclick="return confirm('Delete this application? This cannot be undone.')">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                    Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>